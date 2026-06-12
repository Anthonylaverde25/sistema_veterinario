<?php

declare(strict_types=1);

namespace App\Services\Admin;

use App\Models\Admin\Module;
use App\Models\Admin\TenantCompany;

class TenantModuleService
{
    /**
     * Get all active modules from the master catalog (admin.modules).
     *
     * @return array<int, array{code: string, name: string}>
     */
    public function getAvailableModules(): array
    {
        return Module::query()
            ->where('is_active', true)
            ->get(['code', 'name'])
            ->map(fn (Module $module) => [
                'code' => $module->code,
                'name' => $module->name,
            ])
            ->toArray();
    }

    /**
     * Get the licensed module codes for a specific company within a tenant.
     *
     * @param int $tenantId
     * @param int|null $localCompanyId
     * @return string[]
     */
    public function getLicensedModuleCodes(int $tenantId, ?int $localCompanyId): array
    {
        if ($localCompanyId === null) {
            return [];
        }

        $tenantCompany = TenantCompany::query()
            ->where('tenant_id', $tenantId)
            ->where('local_company_id', $localCompanyId)
            ->first();

        if ($tenantCompany === null) {
            return [];
        }

        return $tenantCompany->modules()
            ->where('is_active', true)
            ->pluck('code')
            ->toArray();
    }
}
