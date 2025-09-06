<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\ApiController;
use App\Models\GradeLevel;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class GradeLevelController extends ApiController {
    public function __construct() {
        $this->authorizeResource( GradeLevel::class, 'grade_level' );
    }
    protected function tenantId(): int {
        return app( 'currentTenant' )->id;
    }

    /**
    * Display a paginated listing of the resource.
    */

    public function index() {
        $levels = GradeLevel::where( 'tenant_id', $this->tenantId() )
        ->paginate( 25 );

        return $this->success( $levels );
    }

    /**
    * Store a newly created resource in storage.
    */

    public function store( Request $request ) {
        $data = $request->validate( [
            'name' => 'required|string|max:255',
            'type' => 'required|in:primary,secondary,university',
        ] );

        $grade = GradeLevel::create( [
            'tenant_id' => $this->tenantId(),
            'name'      => $data[ 'name' ],
            'type'      => $data[ 'type' ],
        ] );

        return $this->success( $grade, 'Grade level created', Response::HTTP_CREATED );
    }

    /**
    * Display the specified resource.
    */

    public function show( GradeLevel $grade ) {
        $this->authorizeTenant( $grade );

        return $this->success( $grade );
    }

    /**
    * Update the specified resource in storage.
    */

    public function update( Request $request, GradeLevel $grade ) {
        $this->authorizeTenant( $grade );

        $data = $request->validate( [
            'name' => 'sometimes|required|string|max:255',
            'type' => 'sometimes|required|in:primary,secondary,university',
        ] );

        $grade->update( $data );

        return $this->success( $grade, 'Grade level updated' );
    }

    /**
    * Remove the specified resource from storage.
    */

    public function destroy( GradeLevel $grade ) {
        $this->authorizeTenant( $grade );
        $grade->delete();

        // 204 responses should be empty
        return response()->noContent();
    }

    /**
    * Ensure the model belongs to the current tenant.
    */
    protected function authorizeTenant( GradeLevel $grade ) {
        if ( $grade->tenant_id !== $this->tenantId() ) {
            abort( Response::HTTP_FORBIDDEN, 'Unauthorized' );
        }
    }
}
