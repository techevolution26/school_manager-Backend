<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\ApiController;
use App\Models\StudentBalance;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class StudentBalanceController extends ApiController {
    /**
    * Display a paginated listing of student balances.
    */

    public function index() {
        $balances = StudentBalance::with( 'student' )
        ->orderBy( 'balance', 'desc' )
        ->paginate( 25 );

        return $this->success( $balances );
    }

    /**
    * Store is not supported for StudentBalance ( auto‑maintained ).
    */

    public function store( Request $request ) {
        return response()->json( [
            'status'  => 'error',
            'message' => 'Cannot manually create a student balance.',
        ], Response::HTTP_METHOD_NOT_ALLOWED );
    }

    /**
    * Display the specified student balance.
    */

    public function show( StudentBalance $studentBalance ) {
        return $this->success(
            $studentBalance->load( 'student' )
        );
    }

    /**
    * Update is not supported for StudentBalance ( auto‑maintained ).
    */

    public function update( Request $request, StudentBalance $studentBalance ) {
        return response()->json( [
            'status'  => 'error',
            'message' => 'Cannot manually update a student balance.',
        ], Response::HTTP_METHOD_NOT_ALLOWED );
    }

    /**
    * Destroy is not supported for StudentBalance ( auto‑maintained ).
    */

    public function destroy( StudentBalance $studentBalance ) {
        return response()->json( [
            'status'  => 'error',
            'message' => 'Cannot delete a student balance.',
        ], Response::HTTP_METHOD_NOT_ALLOWED );
    }
}
