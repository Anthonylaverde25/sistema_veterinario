<?php

namespace App\Http\Resources\Users;

use App\Domain\Entities\Users\User;
use App\Http\Resources\Companies\CompanyResource;
use App\Http\Resources\Roles\RoleResource;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class UserResource extends JsonResource
{
    public function __construct(User $resource)
    {
        parent::__construct($resource);
    }

    public static $wrap = 'user';

    public function toArray(Request $request): array
    {
        /** @var User $user */
        $user = $this->resource;

        return [
            'id' => $user->getId(),
            'name' => $user->getName(),
            'last_name' => $user->getLastName(),
            'full_name' => $user->getFullName(),
            'email' => $user->getEmail(),
            'phone' => $user->getPhone(),
            'address' => $user->getAddress(),
            'siglas' => $user->getSiglas(),
            'color' => $user->getColor(),
            'role' => $user->getRole() ? new RoleResource($user->getRole()) : null,
            'status' => [
                'value' => $user->getStatus()->value,
                'label' => $user->getStatus()->label(),
            ],
            'is_active' => $user->isActive(),
            'needs_password_change' => $user->needsPasswordChange(),
            'observations' => $user->getObservations(),
            'email_verified_at' => $user->getEmailVerifiedAt(),
            'role_id' => $user->getRoleId(),
            'active_company_id' => $user->getActiveCompanyId(),
            'active_company' => $user->getActiveCompany() ? new CompanyResource($user->getActiveCompany()) : null,
            'companies' => $user->getCompanies(),
            'modules' => $user->getActiveCompanyId()
                ? \App\Models\Company::find($user->getActiveCompanyId())?->modules()->pluck('code')->toArray() ?? []
                : [],
            'authorized_employees' => array_map(function ($emp) {
                /** @var \App\Domain\Entities\Employee\Employee $emp */
                return [
                    'id' => $emp->getId(),
                    'full_name' => $emp->getFullName(),
                ];
            }, $user->getAuthorizedEmployees()),
        ];
    }
}
