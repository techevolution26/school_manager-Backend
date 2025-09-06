<?php
// app/Http/Controllers/Api/TenantController.php
namespace App\Http\Controllers\Api;

use App\Http\Controllers\ApiController;
use App\Models\Tenant;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;
class TenantController extends ApiController
{
    use AuthorizesRequests;

public function __construct()
{
    // Wire up resource authorization (viewAny, view, create, update, delete)
    $this->authorizeResource(Tenant::class, 'tenant');
}

    public function index()
    {
        $tenants = Tenant::paginate(25);
        return $this->success($tenants);
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'name'      => 'required|string|max:255|unique:tenants,name',
            'subdomain' => [
                'required',
                'alpha_dash',
                'max:64',
                'unique:tenants,subdomain',
            ],
            'settings'  => 'sometimes|array',
        ]);

        $tenant = Tenant::create([
            'name'      => $data['name'],
            'subdomain' => $data['subdomain'],
            'settings'  => $data['settings'] ?? [],
        ]);

        return $this->success($tenant, 'Tenant created', 201);
    }

    public function show(Tenant $tenant)
    {
        return $this->success($tenant);
    }

    public function update(Request $request, Tenant $tenant)
    {
        $data = $request->validate([
            'name'      => [
                'sometimes',
                'required',
                'string',
                'max:255',
                Rule::unique('tenants', 'name')->ignore($tenant->id),
            ],
            'subdomain' => [
                'sometimes',
                'required',
                'alpha_dash',
                'max:64',
                Rule::unique('tenants', 'subdomain')->ignore($tenant->id),
            ],
            'settings'  => 'sometimes|array',
        ]);

        $tenant->update($data);

        return $this->success($tenant, 'Tenant updated');
    }

    public function destroy(Tenant $tenant)
    {
        $tenant->delete();

        return $this->success(null, 'Tenant deleted', 204);
    }
}
