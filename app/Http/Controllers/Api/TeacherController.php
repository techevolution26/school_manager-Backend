<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\ApiController;
use App\Models\Teacher;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Symfony\Component\HttpFoundation\Response;

class TeacherController extends ApiController {
    public function __construct() {
        $this->authorizeResource( \App\Models\Teacher::class, 'teacher' );
    }

    /**
    * Display a paginated listing of teachers.
    */

    public function index() {
        $teachers = Teacher::with( 'user' )
        ->paginate( 25 );

        return $this->success( $teachers );
    }

    /**
    * Store a newly created teacher in storage.
    */

    public function store( Request $request ) {
        $tenantId = app( 'currentTenant' )->id;

        $data = $request->validate( [
            'user_id' => [
                'required',
                Rule::exists( 'users', 'id' )
                ->where( 'tenant_id', $tenantId )
                // ensure the user has no existing teacher record
                ->whereNotIn( 'id', Teacher::pluck( 'user_id' ) ),
            ],
            'profile' => 'sometimes|array',
        ] );

        $teacher = Teacher::create( $data );

        // Optionally assign the 'teacher' role on the User model:
        $teacher->user->assignRole( 'teacher' );

        return $this->success(
            $teacher->load( 'user' ),
            'Teacher created',
            Response::HTTP_CREATED
        );
    }

    /**
    * Display the specified teacher.
    */

    public function show( Teacher $teacher ) {
        // TenantScope ensures only current‑tenant teachers
        return $this->success( $teacher->load( 'user' ) );
    }

    /**
    * Update the specified teacher in storage.
    */

    public function update( Request $request, Teacher $teacher ) {
        $data = $request->validate( [
            'profile' => 'sometimes|array',
        ] );

        $teacher->update( $data );

        return $this->success(
            $teacher->load( 'user' ),
            'Teacher updated'
        );
    }

    /**
    * Remove the specified teacher from storage.
    */

    public function destroy( Teacher $teacher ) {
        // Optionally revoke the 'teacher' role:
        // $teacher->user->removeRole( 'teacher' );

        $teacher->delete();

        return response()->noContent();
    }
}
