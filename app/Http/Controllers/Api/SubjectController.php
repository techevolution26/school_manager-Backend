<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\ApiController;
use App\Models\Subject;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Symfony\Component\HttpFoundation\Response;

class SubjectController extends ApiController {
    public function __construct() {
        $this->authorizeResource( Subject::class, 'subject' );
    }
    /**
    * Display a paginated listing of the subjects.
    */

    public function index() {
        // TenantScope ensures only current‑tenant subjects
        $subjects = Subject::withCount( 'classes' )
        ->paginate( 25 );

        return $this->success( $subjects );
    }

    /**
    * Store a newly created subject in storage.
    */

    public function store( Request $request ) {
        $tenantId = app( 'currentTenant' )->id;

        $data = $request->validate( [
            'code' => [
                'required',
                'string',
                'max:32',
                Rule::unique( 'subjects', 'code' )
                ->where( 'tenant_id', $tenantId ),
            ],
            'name' => 'required|string|max:255',
        ] );

        $subject = Subject::create( $data );

        return $this->success( $subject, 'Subject created', Response::HTTP_CREATED );
    }

    /**
    * Display the specified subject.
    */

    public function show( Subject $subject ) {
        // TenantScope will 404 if wrong tenant
        return $this->success( $subject->load( 'classes' ) );
    }

    /**
    * Update the specified subject in storage.
    */

    public function update( Request $request, Subject $subject ) {
        $tenantId = app( 'currentTenant' )->id;

        $data = $request->validate( [
            'code' => [
                'sometimes',
                'required',
                'string',
                'max:32',
                Rule::unique( 'subjects', 'code' )
                ->where( 'tenant_id', $tenantId )
                ->ignore( $subject->id ),
            ],
            'name' => 'sometimes|required|string|max:255',
        ] );

        $subject->update( $data );

        return $this->success( $subject, 'Subject updated' );
    }

    /**
    * Remove the specified subject from storage.
    */

    public function destroy( Subject $subject ) {
        $subject->delete();

        return response()->noContent();
    }
}
