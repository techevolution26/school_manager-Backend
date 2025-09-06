<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\ApiController;
use App\Models\ExamPerformanceSummary;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class ExamPerformanceSummaryController extends ApiController {
    /**
    * Display a paginated listing of exam performance summaries.
    */

    public function index() {
        $summaries = ExamPerformanceSummary::with( 'exam' )
        ->orderBy( 'exam_id' )
        ->paginate( 25 );

        return $this->success( $summaries );
    }

    /**
    * Store is not supported ( auto‑maintained ).
    */

    public function store( Request $request ) {
        return response()->json( [
            'status'  => 'error',
            'message' => 'Cannot manually create exam performance summaries.',
        ], Response::HTTP_METHOD_NOT_ALLOWED );
    }

    /**
    * Display the specified summary.
    */

    public function show( ExamPerformanceSummary $examPerformanceSummary ) {
        return $this->success(
            $examPerformanceSummary->load( 'exam' )
        );
    }

    /**
    * Update is not supported ( auto‑maintained ).
    */

    public function update( Request $request, ExamPerformanceSummary $examPerformanceSummary ) {
        return response()->json( [
            'status'  => 'error',
            'message' => 'Cannot manually update exam performance summaries.',
        ], Response::HTTP_METHOD_NOT_ALLOWED );
    }

    /**
    * Destroy is not supported ( auto‑maintained ).
    */

    public function destroy( ExamPerformanceSummary $examPerformanceSummary ) {
        return response()->json( [
            'status'  => 'error',
            'message' => 'Cannot delete exam performance summaries.',
        ], Response::HTTP_METHOD_NOT_ALLOWED );
    }
}
