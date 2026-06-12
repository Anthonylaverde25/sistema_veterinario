<?php

namespace App\Observers;

use App\Models\Admin\Tenant;
use App\Models\Admin\TenantCompany;
use App\Models\Company;
use Illuminate\Support\Facades\Log;

class CompanyObserver
{
    /**
     * Handle the Company "created" event.
     *
     * Automatically mirrors the new local company into the Landlord's
     * tenant_companies table so it becomes available for license assignment.
     */
    public function created(Company $company): void
    {
        $this->syncToLandlord($company);
    }

    /**
     * Handle the Company "updated" event.
     *
     * Keeps the company name in sync with the central mirror.
     */
    public function updated(Company $company): void
    {
        if ($company->isDirty('name')) {
            $this->syncToLandlord($company);
        }
    }

    /**
     * Handle the Company "deleted" event.
     *
     * Removes the mirror from the Landlord. The cascade on tenant_companies
     * will also remove associated company_module records.
     */
    public function deleted(Company $company): void
    {
        $tenantId = $this->resolveTenantId();

        if ($tenantId === null) {
            return;
        }

        TenantCompany::on('admin')
            ->where('tenant_id', $tenantId)
            ->where('local_company_id', $company->id)
            ->delete();
    }

    /**
     * Sync a local company to the Landlord's tenant_companies table.
     */
    private function syncToLandlord(Company $company): void
    {
        $tenantId = $this->resolveTenantId();

        if ($tenantId === null) {
            Log::warning('CompanyObserver: Could not resolve tenant ID. Skipping Landlord sync.', [
                'company_id' => $company->id,
            ]);

            return;
        }

        TenantCompany::on('admin')->updateOrCreate(
            [
                'tenant_id' => $tenantId,
                'local_company_id' => $company->id,
            ],
            [
                'name' => $company->name,
            ]
        );
    }

    /**
     * Resolve the current tenant ID from the request or app context.
     */
    private function resolveTenantId(): ?int
    {
        // Try to get the tenant from the current request (set by IdentifyTenant middleware)
        $tenant = request()->attributes->get('tenant');

        if ($tenant instanceof Tenant) {
            return $tenant->id;
        }

        // Fallback: try to find by the current tenant database connection
        $currentDatabase = config('database.connections.tenant.database');

        if ($currentDatabase !== null && $currentDatabase !== '') {
            $tenant = Tenant::on('admin')
                ->where('db_database', $currentDatabase)
                ->first();

            return $tenant?->id;
        }

        return null;
    }
}
