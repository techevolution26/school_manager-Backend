<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Tenant;
use Carbon\Carbon;

class TenantSeeder extends Seeder
{
    public function run()
    {
        // creating tenants for dev
        $tenants = [
            ['name' => 'Primary School', 'subdomain' => 'primary'],
            ['name' => 'Secondary School', 'subdomain' => 'secondary'],
            ['name' => 'University', 'subdomain' => 'university'],
        ];

        foreach ($tenants as $t) {
            Tenant::updateOrCreate(
                ['subdomain' => $t['subdomain']],
                ['name' => $t['name']]
            );
        }
    }
}
