<?php

namespace App\Services\Admin;

use App\Models\Admin\Tenant;
use Illuminate\Support\Facades\Config;
use Illuminate\Support\Facades\Crypt;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class TenantResolverService
{
    /**
     * Configura la conexión dinámica 'tenant' según el tenant identificado y la establece por defecto.
     */
    public function setTenantConnection(string $identifier): Tenant
    {
        $tenant = $this->resolveTenant($identifier);
        $this->setTenantConnectionFromModel($tenant);

        return $tenant;
    }

    /**
     * Configura la conexión 'tenant' a partir de un modelo Tenant (útil en comandos cuando ya tienes el modelo).
     */
    public function setTenantConnectionFromModel(Tenant $tenant): void
    {
        $password = $tenant->db_password !== null && $tenant->db_password !== ''
            ? Crypt::decryptString($tenant->db_password)
            : '';

        Config::set('database.connections.tenant', [
            'driver' => 'mysql',
            'host' => $tenant->db_host,
            'port' => $tenant->db_port,
            'database' => $tenant->db_database,
            'username' => $tenant->db_username,
            'password' => $password,
            'charset' => 'utf8mb4',
            'collation' => 'utf8mb4_unicode_ci',
            'prefix' => '',
            'strict' => true,
            'engine' => null,
        ]);

        DB::purge('tenant');
        DB::reconnect('tenant');
        DB::setDefaultConnection('tenant');
    }

    /**
     * Obtiene el tenant por identificador (frontend_url o domain) sin cambiar la conexión.
     */
    public function getTenantByIdentifier(string $identifier): Tenant
    {
        return $this->resolveTenant($identifier);
    }

    private function resolveTenant(string $identifier): Tenant
    {
        $normalized = $this->normalizeIdentifier($identifier);
        $candidates = $this->getDomainCandidates($normalized);

        $tenant = $this->findTenantMatch('frontend_url', $candidates)
            ?? $this->findTenantMatch('pos_url', $candidates)
            ?? $this->findTenantMatch('domain', $candidates);

        if ($tenant === null) {
            throw new \RuntimeException(sprintf('Tenant no encontrado para el identificador "%s".', $identifier));
        }

        return $tenant;
    }

    private function normalizeIdentifier(string $value): string
    {
        return rtrim(Str::lower(trim($value)), '/');
    }

    private function getDomainCandidates(string $value): array
    {
        if ($value === '') {
            return [];
        }

        $candidates = [$value];

        $withScheme = str_contains($value, '://') ? $value : 'http://'.$value;
        $host = parse_url($withScheme, PHP_URL_HOST);
        $port = parse_url($withScheme, PHP_URL_PORT);

        if ($host !== null && $host !== false) {
            $hostWithPort = $port ? sprintf('%s:%s', $host, $port) : $host;
            $candidates[] = $hostWithPort;
            $candidates[] = $host;
        }

        return array_values(array_unique(array_filter($candidates)));
    }

    private function findTenantMatch(string $column, array $candidates): ?Tenant
    {
        if ($candidates === []) {
            return null;
        }

        $query = Tenant::query()->whereIn($column, $candidates);
        $orderClause = $this->buildFieldOrderClause($column, $candidates);

        if ($orderClause !== null) {
            $query->orderByRaw($orderClause, $candidates);
        }

        return $query->first();
    }

    private function buildFieldOrderClause(string $column, array $candidates): ?string
    {
        if ($candidates === []) {
            return null;
        }

        $placeholders = implode(', ', array_fill(0, count($candidates), '?'));

        return sprintf('FIELD(%s, %s)', $column, $placeholders);
    }
}
