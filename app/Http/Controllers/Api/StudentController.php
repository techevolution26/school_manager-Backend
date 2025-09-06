<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\ApiController;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class StudentController extends ApiController {
    /**
    * Display a paginated listing of students for the current tenant.
    */

    public function index() {
        $tenantId = $this->currentTenant()->id;

        $students = User::role( 'student' )
        ->where( 'tenant_id', $tenantId )
        ->paginate( 25 );

        return $this->success( $students );
    }

    /**
    * Store a newly created student in storage.
    */

    public function store( Request $request ) {
        $tenantId = $this->currentTenant()->id;

        $data = $request->validate( [
            'name'     => 'required|string|max:255',
            'email'    => "required|email|unique:users,email,NULL,id,tenant_id,{$tenantId}",
            'password' => 'required|string|min:8|confirmed',
        ] );

        $student = User::create( [
            'tenant_id' => $tenantId,
            'name'      => $data[ 'name' ],
            'email'     => $data[ 'email' ],
            'password'  => Hash::make( $data[ 'password' ] ),
        ] );

        $student->assignRole( 'student' );

        return $this->success( $student, 'Student created', 201 );
    }

    /**
    * Display the specified student.
    */

    public function show( string $id ) {
        $tenantId = $this->currentTenant()->id;

        $student = User::role( 'student' )
        ->where( 'tenant_id', $tenantId )
        ->findOrFail( $id );

        return $this->success( $student );
    }

    /**
    * Update the specified student in storage.
    */

    public function update( Request $request, string $id ) {
        $tenantId = $this->currentTenant()->id;

        $student = User::role( 'student' )
        ->where( 'tenant_id', $tenantId )
        ->findOrFail( $id );

        $data = $request->validate( [
            'name'  => 'sometimes|required|string|max:255',
            'email' => "sometimes|required|email|unique:users,email,{$id},id,tenant_id,{$tenantId}",
            // You could also allow password updates here:
            // 'password' => 'sometimes|required|string|min:8|confirmed',
        ] );

        $student->update( $data );

        return $this->success( $student, 'Student updated' );
    }

    /**
    * Remove the specified student from storage.
    */

    public function destroy( string $id ) {
        $tenantId = $this->currentTenant()->id;

        $student = User::role( 'student' )
        ->where( 'tenant_id', $tenantId )
        ->findOrFail( $id );

        $student->delete();

        return $this->success( null, 'Student deleted', 204 );
    }

    /**
    * Helper to fetch the currently identified tenant.
    */
    protected function currentTenant() {
        return app( 'currentTenant' );
    }
}
