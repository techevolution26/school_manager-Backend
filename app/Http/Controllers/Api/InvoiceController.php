<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\ApiController;
use App\Models\Invoice;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Symfony\Component\HttpFoundation\Response;

class InvoiceController extends ApiController {
    public function __construct() {
        $this->authorizeResource( \App\Models\Invoice::class, 'invoice' );
    }

    /**
    * Display a paginated listing of invoices.
    */

    public function index() {
        $invoices = Invoice::with( [ 'student', 'payments' ] )
        ->orderBy( 'issued_at', 'desc' )
        ->paginate( 25 );

        return $this->success( $invoices );
    }

    /**
    * Store a newly created invoice in storage.
    */

    public function store( Request $request ) {
        $tenantId = app( 'currentTenant' )->id;

        $data = $request->validate( [
            'student_id'     => [
                'required',
                Rule::exists( 'users', 'id' )->where( 'tenant_id', $tenantId ),
            ],
            'issued_at'      => 'required|date',
            'due_at'         => 'nullable|date|after_or_equal:issued_at',
            'status'         => [ 'required', Rule::in( [ 'draft', 'issued', 'paid', 'overdue' ] ) ],
            'line_items'     => 'required|array|min:1',
            'line_items.*.code'        => 'required|string',
            'line_items.*.description' => 'required|string',
            'line_items.*.amount'      => 'required|numeric|min:0',
        ] );

        // Calculate total
        $total = collect( $data[ 'line_items' ] )->sum( 'amount' );

        $invoice = Invoice::create( [
            'student_id'   => $data[ 'student_id' ],
            'issued_at'    => $data[ 'issued_at' ],
            'due_at'       => $data[ 'due_at' ] ?? null,
            'status'       => $data[ 'status' ],
            'line_items'   => $data[ 'line_items' ],
            'total_amount'=> $total,
        ] );

        return $this->success(
            $invoice->load( [ 'student', 'payments' ] ),
            'Invoice created',
            Response::HTTP_CREATED
        );
    }

    /**
    * Display the specified invoice.
    */

    public function show( Invoice $invoice ) {
        return $this->success(
            $invoice->load( [ 'student', 'payments' ] )
        );
    }

    /**
    * Update the specified invoice in storage.
    */

    public function update( Request $request, Invoice $invoice ) {
        $tenantId = app( 'currentTenant' )->id;

        $data = $request->validate( [
            'issued_at'      => 'sometimes|required|date',
            'due_at'         => 'sometimes|nullable|date|after_or_equal:issued_at',
            'status'         => [ 'sometimes', 'required', Rule::in( [ 'draft', 'issued', 'paid', 'overdue' ] ) ],
            'line_items'     => 'sometimes|required|array|min:1',
            'line_items.*.code'        => 'required_with:line_items|string',
            'line_items.*.description' => 'required_with:line_items|string',
            'line_items.*.amount'      => 'required_with:line_items|numeric|min:0',
        ] );

        if ( isset( $data[ 'line_items' ] ) ) {
            $data[ 'total_amount' ] = collect( $data[ 'line_items' ] )->sum( 'amount' );
        }

        $invoice->update( $data );

        return $this->success(
            $invoice->load( [ 'student', 'payments' ] ),
            'Invoice updated'
        );
    }

    /**
    * Remove the specified invoice from storage.
    */

    public function destroy( Invoice $invoice ) {
        $invoice->delete();

        return response()->noContent();
    }
}
