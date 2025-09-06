<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\ApiController;
use App\Models\Attendance;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Symfony\Component\HttpFoundation\Response;

class AttendanceController extends ApiController {
    /**
    * Display a paginated listing of attendance records.
    */

    public function index() {
        $records = Attendance::with( [ 'student', 'class' ] )
        ->orderBy( 'date', 'desc' )
        ->paginate( 25 );

        return $this->success( $records );
    }

    /**
    * Store a newly created attendance record in storage.
    */

    public function store( Request $request ) {
        $tenantId = app( 'currentTenant' )->id;

        $data = $request->validate( [
            'class_id'   => [
                'required',
                Rule::exists( 'classes', 'id' )->where( 'tenant_id', $tenantId ),
            ],
            'student_id' => [
                'required',
                Rule::exists( 'users', 'id' )->where( 'tenant_id', $tenantId ),
            ],
            'date'       => 'required|date',
            'status'     => [ 'required', Rule::in( [ 'present', 'absent', 'late' ] ) ],
        ] );

        // Prevent duplicate for same class, student, date
        $exists = Attendance::withoutGlobalScope( \App\Scopes\TenantScope::class )
        ->where( 'tenant_id', $tenantId )
        ->where( 'class_id', $data[ 'class_id' ] )
        ->where( 'student_id', $data[ 'student_id' ] )
        ->where( 'date', $data[ 'date' ] )
        ->exists();

        if ( $exists ) {
            return $this->error( 'Attendance already recorded for this date', 422 );
        }

        $record = Attendance::create( $data );

        return $this->success(
            $record->load( [ 'student', 'class' ] ),
            'Attendance recorded',
            Response::HTTP_CREATED
        );
    }

    /**
    * Display the specified attendance record.
    */

    public function show( Attendance $attendance ) {
        return $this->success(
            $attendance->load( [ 'student', 'class' ] )
        );
    }

    /**
    * Update the specified attendance record in storage.
    */

    public function update( Request $request, Attendance $attendance ) {
        $tenantId = app( 'currentTenant' )->id;

        $data = $request->validate( [
            'status' => [ 'required', Rule::in( [ 'present', 'absent', 'late' ] ) ],
        ] );

        $attendance->update( $data );

        return $this->success(
            $attendance->load( [ 'student', 'class' ] ),
            'Attendance updated'
        );
    }

    /**
    * Remove the specified attendance record from storage.
    */

    public function destroy( Attendance $attendance ) {
        $attendance->delete();

        return response()->noContent();
    }
}
