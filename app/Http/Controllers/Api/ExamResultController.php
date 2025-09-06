<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\ApiController;
use App\Models\ExamResult;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Symfony\Component\HttpFoundation\Response;

class ExamResultController extends ApiController {
    public function __construct() {
        $this->authorizeResource( \App\Models\ExamResult::class, 'examResult' );
    }

    /**
    * Display a paginated listing of exam results.
    */

    public function index() {
        $results = ExamResult::with( [ 'exam', 'student' ] )
        ->paginate( 25 );

        return $this->success( $results );
    }

    /**
    * Store a newly created exam result in storage.
    */

    public function store( Request $request ) {
        $tenantId = app( 'currentTenant' )->id;

        $data = $request->validate( [
            'exam_id'    => [
                'required',
                Rule::exists( 'exams', 'id' )->where( 'tenant_id', $tenantId ),
            ],
            'student_id' => [
                'required',
                Rule::exists( 'users', 'id' )->where( 'tenant_id', $tenantId ),
            ],
            'score'      => 'required|numeric|min:0',
            'answers'    => 'sometimes|array',
        ] );

        $result = ExamResult::create( $data );

        return $this->success(
            $result->load( [ 'exam', 'student' ] ),
            'Exam result recorded',
            Response::HTTP_CREATED
        );
    }

    /**
    * Display the specified exam result.
    */

    public function show( ExamResult $examResult ) {
        return $this->success(
            $examResult->load( [ 'exam', 'student' ] )
        );
    }

    /**
    * Update the specified exam result in storage.
    */

    public function update( Request $request, ExamResult $examResult ) {
        $tenantId = app( 'currentTenant' )->id;

        $data = $request->validate( [
            'score'   => 'sometimes|required|numeric|min:0',
            'answers' => 'sometimes|array',
        ] );

        $examResult->update( $data );

        return $this->success(
            $examResult->load( [ 'exam', 'student' ] ),
            'Exam result updated'
        );
    }

    /**
    * Remove the specified exam result from storage.
    */

    public function destroy( ExamResult $examResult ) {
        $examResult->delete();

        return response()->noContent();
    }
}
