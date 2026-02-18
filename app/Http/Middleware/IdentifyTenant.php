<?php

namespace App\Http\Middleware;

use App\Models\Admin\Tenant;
use App\Services\Admin\TenantResolverService;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class IdentifyTenant
{
    public function __construct(
        private readonly TenantResolverService $resolver
    ) {
    }

    public function handle(Request $request, Closure $next): Response
    {
        if ($request->isMethod('OPTIONS') || app()->runningUnitTests()) {
            return $next($request);
        }

        if ($this->shouldSkipTenantResolution($request)) {
            return $next($request);
        }

        $identifier = $this->resolveIdentifier($request);

        if ($identifier === null || $identifier === '') {
            return $this->errorResponse(
                config('tenants.errors.missing_identifier.message'),
                config('tenants.errors.missing_identifier.status', 400)
            );
        }

        try {
            $tenant = $this->resolver->setTenantConnection($identifier);
            $request->attributes->set('tenant', $tenant);
        } catch (\Throwable $e) {
            return $this->errorResponse(
                config('tenants.errors.tenant_not_found.message') . ' ' . $e->getMessage(),
                config('tenants.errors.tenant_not_found.status', 403)
            );
        }

        return $next($request);
    }

    /**
     * Rutas o métodos que no pasan por la resolución de tenant.
     */
    private function shouldSkipTenantResolution(Request $request): bool
    {
        $patterns = config('tenants.exclude_patterns', []);
        foreach ($patterns as $pattern) {
            if ($request->is($pattern) || $request->is('api/' . $pattern)) {
                return true;
            }
        }

        $methods = config('tenants.exclude_methods', []);
        if (in_array(strtoupper($request->method()), $methods, true)) {
            return true;
        }

        return false;
    }

    /**
     * Obtiene el identificador del tenant: headers (por prioridad) o host.
     */
    private function resolveIdentifier(Request $request): ?string
    {
        $headers = config('tenants.identifier_headers', [
            'X-Tenant-Identifier',
            'X-Frontend-Url',
            'Origin',
            'Referer',
        ]);

        foreach ($headers as $header) {
            $value = $request->header($header);
            if (is_string($value) && trim($value) !== '') {
                return trim($value);
            }
        }

        if (config('tenants.fallback_to_host', true)) {
            $host = $request->getHttpHost();
            if (is_string($host) && $host !== '') {
                return $host;
            }
        }

        return null;
    }

    private function errorResponse(string $message, int $status): Response
    {
        return response()->json([
            'message' => $message,
        ], $status);
    }
}
