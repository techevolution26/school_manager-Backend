<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\ApiController;
use App\Models\FeeStructure;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Symfony\Component\HttpFoundation\Response;

class FeeStructureController extends ApiController {
    /**
    * Display a paginated listing of fee structures.
    */

    public function index() {
        $fees = FeeStructure::orderBy( 'code' )
        ->paginate( 25 );

        return $this->success( $fees );
    }

    /**
    * Store a newly created fee structure in storage.
    */

    public function store( Request $request ) {
        $tenantId = app( 'currentTenant' )->id;

        $data = $request->validate( [
            'code'          => [
                'required', 'string', 'max:32',
                Rule::unique( 'fee_structures', 'code' )
                ->where( 'tenant_id', $tenantId ),
            ],
            'name'          => 'required|string|max:255',
            'amount'        => 'required|numeric|min:0',
            'frequency'     => [ 'required', Rule::in( [ 'one_time', 'termly', 'yearly' ] ) ],
            'applicable_to' => 'sometimes|array', // e.g. [ 'grade_1', 'class_2' ]
        ] );

        $fee = FeeStructure::create( $data );

        return $this->success(
            $fee,
            'Fee structure created',
            Response::HTTP_CREATED
        );
    }

    /**
    * Display the specified fee structure.
    */

    public function show( FeeStructure $feeStructure ) {
        return $this->success( $feeStructure );
    }

    /**
    * Update the specified fee structure in storage.
    */

    public function update( Request $request, FeeStructure $feeStructure ) {
        $tenantId = app( 'currentTenant' )->id;

        $data = $request->validate( [
            'code'          => [
                'sometimes', 'required', 'string', 'max:32',
                Rule::unique( 'fee_structures', 'code' )
                ->ignore( $feeStructure->id )
                ->where( 'tenant_id', $tenantId ),
            ],
            'name'          => 'sometimes|required|string|max:255',
            'amount'        => 'sometimes|required|numeric|min:0',
            'frequency'     => [ 'sometimes', 'required', Rule::in( [ 'one_time', 'termly', 'yearly' ] ) ],
            'applicable_to' => 'sometimes|array',
        ] );

        $feeStructure->update( $data );

        return $this->success(
            $feeStructure,
            'Fee structure updated'
        );
    }

    /**
    * Remove the specified fee structure from storage.
    */

    public function destroy( FeeStructure $feeStructure ) {
        $feeStructure->delete();

        return response()->noContent();
    }
}
