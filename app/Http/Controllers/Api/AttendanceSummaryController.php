<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\ApiController;
use App\Models\AttendanceSummary;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class AttendanceSummaryController extends ApiController {
    /**
    * Display a paginated listing of attendance summaries.
    */

    public function index() {
        $summaries = AttendanceSummary::with( 'class' )
        ->orderBy( 'date', 'desc' )
        ->paginate( 25 );

        return $this->success( $summaries );
    }

    /**
    * Store is not supported ( auto‑maintained ).
    */

    public function store( Request $request ) {
        return response()->json( [
            'status'  => 'error',
            'message' => 'Cannot manually create attendance summaries.',
        ], Response::HTTP_METHOD_NOT_ALLOWED );
    }

    /**
    * Display the specified summary.
    */

    public function show( AttendanceSummary $attendanceSummary ) {
        return $this->success(
            $attendanceSummary->load( 'class' )
        );
    }

    /**
    * Update is not supported ( auto‑maintained ).
    */

    public function update( Request $request, AttendanceSummary $attendanceSummary ) {
        return response()->json( [
            'status'  => 'error',
            'message' => 'Cannot manually update attendance summaries.',
        ], Response::HTTP_METHOD_NOT_ALLOWED );
    }

    /**
    * Destroy is not supported ( auto‑maintained ).
    */

    public function destroy( AttendanceSummary $attendanceSummary ) {
        return response()->json( [
            'status'  => 'error',
            'message' => 'Cannot delete attendance summaries.',
        ], Response::HTTP_METHOD_NOT_ALLOWED );
    }
}
