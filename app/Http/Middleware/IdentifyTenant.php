<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use App\Models\Tenant;
use Symfony\Component\HttpFoundation\Response;

class IdentifyTenant {
    public function handle( Request $request, Closure $next ): mixed {
        // 1 ) Header override ( highest priority )
        $tenantId = $request->header( 'X-Tenant-ID', $request->query( 'tenant' ) ?? null );

        // 2 ) Subdomain fallback ( only if no explicit tenant )
        if ( ! $tenantId ) {
            $host = $request->getHost();
            // example: acme.schoolmanager.test
            $parts = explode( '.', $host );
            // If host is like 'localhost' or '127.0.0.1', skip
            if ( count( $parts ) > 2 || ( count( $parts ) === 2 && $parts[ 1 ] !== 'localhost' ) ) {
                $tenantId = $parts[ 0 ];
            }
        }

        if ( ! $tenantId ) {
            return response()->json( [ 'message' => 'No tenant identifier provided' ], 400 );
        }

        // Resolve tenant by id or subdomain
        $tenant = Tenant::where( 'id', $tenantId )
        ->orWhere( 'subdomain', $tenantId )
        ->first();

        if ( ! $tenant ) {
            return response()->json( [ 'message' => 'Tenant not found' ], 404 );
        }

        // Bind tenant to container and to request attribute
        app()->instance( 'currentTenant', $tenant );
        $request->attributes->set( 'currentTenant', $tenant );

        return $next( $request );
    }
}
