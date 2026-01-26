<?php

namespace App\Infrastructure\Persistence\Eloquent\Repositories\Company;

use App\Domain\Interfaces\Companies\CompanyRepositoryActionInterface;
use App\Models\User;
use Illuminate\Support\Facades\Auth;

class EloquentCompanyActions implements CompanyRepositoryActionInterface
{
    public function changeActiveCompany(int $companyId): void
    {
        /** @var User $user */
        $user = Auth::user();

        if ($user) {
            $user->active_company_id = $companyId;
            $user->save();
        }
    }
}
