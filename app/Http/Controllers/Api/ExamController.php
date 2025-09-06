<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\ApiController;
use App\Models\Exam;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Symfony\Component\HttpFoundation\Response;

class ExamController extends ApiController {

    public function __construct() {
        $this->authorizeResource( Exam::class, 'exam' );
    }

    /**
    * Display a paginated listing of exams.
    */

    public function index() {
        $exams = Exam::with( [ 'class', 'subject' ] )
        ->orderBy( 'starts_at', 'desc' )
        ->paginate( 25 );

        return $this->success( $exams );
    }

    /**
    * Store a newly created exam in storage.
    */

    public function store( Request $request ) {
        $tenantId = app( 'currentTenant' )->id;

        $data = $request->validate( [
            'class_id'        => [
                'required',
                Rule::exists( 'classes', 'id' )->where( 'tenant_id', $tenantId ),
            ],
            'subject_id'      => [
                'required',
                Rule::exists( 'subjects', 'id' )->where( 'tenant_id', $tenantId ),
            ],
            'title'           => 'required|string|max:255',
            'starts_at'       => 'required|date',
            'duration_minutes'=> 'required|integer|min:1',
            'is_online'       => 'sometimes|boolean',
        ] );

        $exam = Exam::create( $data );

        return $this->success(
            $exam->load( [ 'class', 'subject' ] ),
            'Exam created',
            Response::HTTP_CREATED
        );
    }

    /**
    * Display the specified exam.
    */

    public function show( Exam $exam ) {
        return $this->success(
            $exam->load( [ 'class', 'subject', 'questions' ] )
        );
    }

    /**
    * Update the specified exam in storage.
    */

    public function update( Request $request, Exam $exam ) {
        $tenantId = app( 'currentTenant' )->id;

        $data = $request->validate( [
            'class_id'        => [
                'sometimes', 'required',
                Rule::exists( 'classes', 'id' )->where( 'tenant_id', $tenantId ),
            ],
            'subject_id'      => [
                'sometimes', 'required',
                Rule::exists( 'subjects', 'id' )->where( 'tenant_id', $tenantId ),
            ],
            'title'           => 'sometimes|required|string|max:255',
            'starts_at'       => 'sometimes|required|date',
            'duration_minutes'=> 'sometimes|required|integer|min:1',
            'is_online'       => 'sometimes|boolean',
        ] );

        $exam->update( $data );

        return $this->success(
            $exam->load( [ 'class', 'subject', 'questions' ] ),
            'Exam updated'
        );
    }

    /**
    * Remove the specified exam from storage.
    */

    public function destroy( Exam $exam ) {
        $exam->delete();

        return response()->noContent();
    }
}
