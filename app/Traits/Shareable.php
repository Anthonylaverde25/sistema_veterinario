<?php

namespace App\Traits;

use App\Models\Company;
use Illuminate\Support\Facades\Auth;

trait Shareable
{
    /**
     * Nombre de la relación morf para modelos polimórficos (bankable, addressable, contactable).
     * Sobrescribe en el modelo y devuelve el nombre o null.
     */
    protected static function getShareableMorphName(): ?string
    {
        return null;
    }

    /**
     * Nombre de la relación belongsToMany con Company (ej: 'companies').
     * Sobrescribe en el modelo y devuelve el nombre o null.
     */
    protected static function getShareableCompaniesRelation(): ?string
    {
        return null;
    }

    /**
     * Scope para filtrar por la empresa activa del usuario.
     * - Si getShareableCompaniesRelation() devuelve nombre: filtra por whereHas(relation, company_id).
     * - Si getShareableMorphName() devuelve nombre: filtra por morph a Company.
     * - En caso contrario: filtra por columna company_id.
     */
    public function scopeForActiveCompany($query)
    {
        $activeCompanyId = null;

        if (Auth::check()) {
            $user = Auth::user();
            if ($user instanceof \App\Models\Employee) {
                $activeCompanyId = $user->company_id;
            } else {
                /** @var \App\Models\User $user */
                $activeCompanyId = $user->active_company_id;
            }
        }

        if ($activeCompanyId === null) {
            $activeCompanyId = 1;
        }

        $companiesRelation = static::getShareableCompaniesRelation();
        if ($companiesRelation !== null) {
            return $query->whereHas($companiesRelation, function ($q) use ($activeCompanyId) {
                $q->where('companies.id', $activeCompanyId);
            });
        }

        $morphName = static::getShareableMorphName();
        if ($morphName !== null) {
            return $query->where($morphName.'_type', Company::class)
                ->where($morphName.'_id', $activeCompanyId);
        }

        return $query->where('company_id', $activeCompanyId);
    }
}
