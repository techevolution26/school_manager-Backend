<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\ApiController;
use App\Models\Classes;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class ClassController extends ApiController {
    public function __construct() {
        $this->authorizeResource( Classes::class, 'class' );
    }
    /**
    * Display a paginated listing of classes.
    */

    public function index() {
        // TenantScope is applied automatically
        $classes = Classes::with( 'gradeLevel' )
        ->paginate( 25 );

        return $this->success( $classes );
    }

    /**
    * Store a newly created class in storage.
    */

    public function store( Request $request ) {
        $data = $request->validate( [
            'grade_level_id' => 'required|exists:grade_levels,id',
            'name'           => 'required|string|max:255',
        ] );

        $class = Classes::create( $data );

        return $this->success( $class, 'Class created', Response::HTTP_CREATED );
    }

    /**
    * Display the specified class.
    */

    public function show( Classes $class ) {
        // TenantScope ensures it belongs to current tenant—or 404s
        return $this->success( $class->load( 'gradeLevel' ) );
    }

    /**
    * Update the specified class in storage.
    */

    public function update( Request $request, Classes $class ) {
        $data = $request->validate( [
            'grade_level_id' => 'sometimes|required|exists:grade_levels,id',
            'name'           => 'sometimes|required|string|max:255',
        ] );

        $class->update( $data );

        return $this->success( $class, 'Class updated' );
    }

    /**
    * Remove the specified class from storage.
    */

    public function destroy( Classes $class ) {
        $class->delete();

        // 204 No Content ( empty response )
        return response()->noContent();
    }
}
