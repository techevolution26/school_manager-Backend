<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\ApiController;
use App\Models\Enrollment;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Symfony\Component\HttpFoundation\Response;

class EnrollmentController extends ApiController {
    public function __construct() {
        $this->authorizeResource( Enrollment::class, 'enrollment' );
    }

    /**
    * Display a paginated listing of enrollments.
    */

    public function index() {
        // TenantScope ensures only current‑tenant enrollments
        $enrollments = Enrollment::with( [ 'student', 'class' ] )
        ->paginate( 25 );

        return $this->success( $enrollments );
    }

    /**
    * Store a newly created enrollment in storage.
    */

    public function store( Request $request ) {
        $tenantId = app( 'currentTenant' )->id;

        $data = $request->validate( [
            'student_id' => [
                'required',
                Rule::exists( 'users', 'id' )
                ->where( 'tenant_id', $tenantId ),
            ],
            'class_id'   => [
                'required',
                Rule::exists( 'classes', 'id' )
                ->where( 'tenant_id', $tenantId ),
            ],
        ] );

        $enrollment = Enrollment::create( $data );

        return $this->success(
            $enrollment->load( [ 'student', 'class' ] ),
            'Enrollment created',
            Response::HTTP_CREATED
        );
    }

    /**
    * Display the specified enrollment.
    */

    public function show( Enrollment $enrollment ) {
        // TenantScope auto‑404s if it belongs to another tenant
        return $this->success(
            $enrollment->load( [ 'student', 'class' ] )
        );
    }

    /**
    * Update the specified enrollment in storage.
    */

    public function update( Request $request, Enrollment $enrollment ) {
        $tenantId = app( 'currentTenant' )->id;

        $data = $request->validate( [
            'student_id' => [
                'sometimes',
                'required',
                Rule::exists( 'users', 'id' )
                ->where( 'tenant_id', $tenantId ),
            ],
            'class_id'   => [
                'sometimes',
                'required',
                Rule::exists( 'classes', 'id' )
                ->where( 'tenant_id', $tenantId ),
            ],
        ] );

        $enrollment->update( $data );

        return $this->success(
            $enrollment->load( [ 'student', 'class' ] ),
            'Enrollment updated'
        );
    }

    /**
    * Remove the specified enrollment from storage.
    */

    public function destroy( Enrollment $enrollment ) {
        $enrollment->delete();

        return response()->noContent();
    }
}
