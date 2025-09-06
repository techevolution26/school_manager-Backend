<?php
namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules\Password;

class AuthController extends Controller
{
    // Registration (tenant-scoped)
    public function register(Request $req)
    {
        $data = $req->validate([
            'name'     => 'required|string|max:255',
            'email'    => 'required|email|unique:users,email',
            'password' => ['required','confirmed', Password::defaults()],
            'role'     => ['required','in:student,teacher,guardian,admin'],
        ]);

        $tenant = app('currentTenant') ?? null;
        if (! $tenant) {
            return response()->json(['message' => 'Tenant not identified'], 400);
        }

        $user = User::create([
            'tenant_id' => $tenant->id,
            'name'      => $data['name'],
            'email'     => $data['email'],
            'password'  => Hash::make($data['password']),
            'status'    => 'pending',
        ]);

        // assigning role later via admin or add to pivot; returning pending message
        return response()->json([
            'pending' => true,
            'message' => 'Your account is pending approval.',
            'user'    => $user
        ], 201);
    }

    // Token-based login. Returns plain text token and user + roles/permissions.
  public function login(Request $req)
{
    $creds = $req->validate([
        'email'    => 'required|email',
        'password' => 'required|string',
        'device_name' => 'nullable|string',
    ]);

    $tenant = app('currentTenant') ?? null;
    if (! $tenant) {
        return response()->json(['message' => 'Tenant required'], 400);
    }

    $user = User::where('email', $creds['email'])
        ->where('tenant_id', $tenant->id)
        ->first();

    if (! $user || ! Hash::check($creds['password'], $user->password)) {
        return response()->json(['message' => 'Invalid credentials'], 401);
    }

    if ($user->status !== 'active') {
        return response()->json(['message' => 'Account not active. Please wait for admin approval.'], 403);
    }

    $device = $creds['device_name'] ?? 'api-token';
    $plainTextToken = $user->createToken($device, ['*'])->plainTextToken;

    // SAFELY load roles (tenant-scoped) and permissions
    $roles = collect([]);
    if (class_exists(\App\Models\Role::class)) {
        $user->loadMissing('roles');

        $tenantId = app()->has('currentTenant') ? app('currentTenant')->id : null;
        if ($tenantId) {
            // filter roles for current tenant-NOT directly assign to $user->roles
            $filtered = $user->roles->filter(function ($r) use ($tenantId) {
                return ($r->pivot->tenant_id ?? null) == $tenantId;
            })->values();

            // attach filtered collection properly to the model
            $user->setRelation('roles', $filtered);

            // also expose names as a simple array for convenience
            $roles = $filtered->pluck('name');
        } else {
            $roles = $user->roles->pluck('name');
        }
    }

    $permissions = [];
    if (method_exists($user, 'getAllPermissions')) {
        $permissions = $user->getAllPermissions()->pluck('name');
    }

    return response()->json([
        'user' => $user,
        'roles' => $roles,
        'permissions' => $permissions,
        'access_token' => $plainTextToken,
        'token_type' => 'Bearer',
    ]);
}



    // Revoke the current token used for the request
    public function logout(Request $req)
    {
        $token = $req->user()?->currentAccessToken();
        if ($token) {
            $token->delete();
        }
        return response()->json(['message' => 'Logged out']);
    }

    // helper to retrieve current tenant
    protected function currentTenant()
    {
        return app('currentTenant');
    }
}
