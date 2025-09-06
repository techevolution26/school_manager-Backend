<?php
namespace App\Http\Controllers\Api\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;

class UserApprovalController extends Controller {
    use AuthorizesRequests;

    public function index( Request $req ) {
        $tenant = app( 'currentTenant' );
        $users = User::where( 'tenant_id', $tenant->id )
        ->where( 'status', 'pending' )
        ->get();

        return response()->json( $users );
    }

    public function update( Request $req, User $user ) {
        // Ensuring the user belongs to this tenant
        $tenant = app( 'currentTenant' );
        if ( $user->tenant_id !== $tenant->id ) {
            return response()->json( [ 'message' => 'User does not belong to this tenant' ], 403 );
        }

        // Authorize the action ( uses UserPolicy@approve )
        $this->authorize( 'approve', $user );

        $data = $req->validate( [
            'status' => [ 'required', 'in:active,suspended' ],
            'role'   => [ 'sometimes', 'in:student,teacher,guardian,admin' ],
        ] );

        if ( isset( $data[ 'role' ] ) ) {
            $user->role = $data[ 'role' ];
        }

        $user->status = $data[ 'status' ];
        $user->save();

        return response()->json( $user );
    }
}
