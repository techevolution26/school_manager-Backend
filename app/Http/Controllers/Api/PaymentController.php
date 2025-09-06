<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\ApiController;
use App\Models\Payment;
use App\Models\Invoice;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Symfony\Component\HttpFoundation\Response;
use Illuminate\Support\Facades\DB;

class PaymentController extends ApiController
{
    public function __construct()
{
    $this->authorizeResource(\App\Models\Payment::class, 'payment');
}

    /**
     * Display a paginated listing of payments.
     */
    public function index()
    {
        $payments = Payment::with(['student','invoices'])
                            ->orderBy('paid_at','desc')
                            ->paginate(25);

        return $this->success($payments);
    }

    /**
     * Store a newly created payment and apply to invoices.
     */
    public function store(Request $request)
    {
        $tenantId = app('currentTenant')->id;

        $data = $request->validate([
            'student_id' => [
                'required',
                Rule::exists('users','id')->where('tenant_id',$tenantId),
            ],
            'paid_at'    => 'required|date',
            'amount'     => 'required|numeric|min:0.01',
            'method'     => ['required', Rule::in(['cash','card','bank_transfer','mobile_money','cheque'])],
            'details'    => 'sometimes|array',
            'invoices'   => 'sometimes|array',
            'invoices.*.id'     => [
                'required',
                Rule::exists('invoices','id')->where('tenant_id',$tenantId),
            ],
            'invoices.*.amount' => 'required_with:invoices|numeric|min:0.01',
        ]);

        // Create payment
        $payment = Payment::create([
            'student_id' => $data['student_id'],
            'reference'  => $data['reference'] ?? 'PAY-'.now()->format('YmdHis').'-'.rand(100,999),
            'paid_at'    => $data['paid_at'],
            'amount'     => $data['amount'],
            'method'     => $data['method'],
            'details'    => $data['details'] ?? [],
        ]);

        // Apply to invoices if provided
        if (!empty($data['invoices'])) {
            $attach = [];
            foreach ($data['invoices'] as $inv) {
                $attach[$inv['id']] = ['applied_amount' => $inv['amount']];
            }
            $payment->invoices()->sync($attach);

            // Update each invoice status and student balance
            foreach ($payment->invoices as $invoice) {
                $totalPaid = $invoice->payments()->sum('invoice_payment.applied_amount');
                $invoice->status = $totalPaid >= $invoice->total_amount ? 'paid' : 'issued';
                $invoice->save();

                // Update student_balances.total_invoiced if needed
            }
        }

        return $this->success(
            $payment->load(['student','invoices']),
            'Payment recorded',
            Response::HTTP_CREATED
        );
    }

    /**
     * Display the specified payment.
     */
    public function show(Payment $payment)
    {
        return $this->success(
            $payment->load(['student','invoices'])
        );
    }

    /**
     * Update the specified payment (e.g. details or date).
     */
    public function update(Request $request, Payment $payment)
    {
        $data = $request->validate([
            'paid_at' => 'sometimes|required|date',
            'details' => 'sometimes|array',
        ]);

        $payment->update($data);

        return $this->success(
            $payment->load(['student','invoices']),
            'Payment updated'
        );
    }

    /**
     * Remove the specified payment from storage.
     */
    public function destroy(Payment $payment)
    {
        DB::transaction(function() use ($payment) {
            // Detach pivot
            $payment->invoices()->detach();
            $payment->delete();
        });

        return response()->noContent();
    }
}
