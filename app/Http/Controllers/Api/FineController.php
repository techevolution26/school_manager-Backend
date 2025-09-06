<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\ApiController;
use App\Models\Fine;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Symfony\Component\HttpFoundation\Response;

class FineController extends ApiController {
    /**
    * Display a paginated listing of fines.
    */

    public function index() {
        $fines = Fine::with( 'loan' )
        ->orderBy( 'created_at', 'desc' )
        ->paginate( 25 );

        return $this->success( $fines );
    }

    /**
    * Store a newly created fine in storage.
    */

    public function store( Request $request ) {
        $tenantId = app( 'currentTenant' )->id;

        $data = $request->validate( [
            'loan_id' => [
                'required',
                Rule::exists( 'book_loans', 'id' )->where( 'tenant_id', $tenantId ),
            ],
            'amount'  => 'required|numeric|min:0.01',
            'paid'    => 'sometimes|boolean',
        ] );

        $fine = Fine::create( [
            'loan_id' => $data[ 'loan_id' ],
            'amount'  => $data[ 'amount' ],
            'paid'    => $data[ 'paid' ] ?? false,
        ] );

        return $this->success(
            $fine->load( 'loan' ),
            'Fine created',
            Response::HTTP_CREATED
        );
    }

    /**
    * Display the specified fine.
    */

    public function show( Fine $fine ) {
        return $this->success( $fine->load( 'loan' ) );
    }

    /**
    * Update the specified fine in storage.
    */

    public function update( Request $request, Fine $fine ) {
        $data = $request->validate( [
            'amount' => 'sometimes|required|numeric|min:0.01',
            'paid'   => 'sometimes|required|boolean',
        ] );

        $fine->update( $data );

        return $this->success(
            $fine->load( 'loan' ),
            'Fine updated'
        );
    }

    /**
    * Remove the specified fine from storage.
    */

    public function destroy( Fine $fine ) {
        $fine->delete();

        return response()->noContent();
    }
}
