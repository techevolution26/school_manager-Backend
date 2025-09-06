<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\ApiController;
use App\Models\Notification;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Symfony\Component\HttpFoundation\Response;

class NotificationController extends ApiController {
    /**
    * Display a listing of notifications for the current user.
    */

    public function index() {
        $user = auth()->user();

        $notifications = Notification::where( 'user_id', $user->id )
        ->orderBy( 'created_at', 'desc' )
        ->paginate( 25 );

        return $this->success( $notifications );
    }

    /**
    * Store a newly created notification.
    */

    public function store( Request $request ) {
        $tenantId = app( 'currentTenant' )->id;

        $data = $request->validate( [
            'user_id' => [
                'required',
                Rule::exists( 'users', 'id' )->where( 'tenant_id', $tenantId ),
            ],
            'type'    => 'required|string|max:255',
            'data'    => 'sometimes|array',
        ] );

        $notification = Notification::create( $data );

        return $this->success(
            $notification,
            'Notification created',
            Response::HTTP_CREATED
        );
    }

    /**
    * Display the specified notification ( if it belongs to current user ).
    */

    public function show( Notification $notification ) {
        $this->authorizeUser( $notification );

        return $this->success( $notification );
    }

    /**
    * Update the specified notification. Use to mark as read.
    */

    public function update( Request $request, Notification $notification ) {
        $this->authorizeUser( $notification );

        $data = $request->validate( [
            'read_at' => 'required|date',
        ] );

        $notification->update( $data );

        return $this->success( $notification, 'Notification updated' );
    }

    /**
    * Remove the specified notification from storage.
    */

    public function destroy( Notification $notification ) {
        $this->authorizeUser( $notification );

        $notification->delete();

        return response()->noContent();
    }

    /**
    * Ensure the notification belongs to the current user.
    */
    protected function authorizeUser( Notification $notification ) {
        if ( $notification->user_id !== auth()->id() ) {
            abort( Response::HTTP_FORBIDDEN, 'Unauthorized' );
        }
    }
}
