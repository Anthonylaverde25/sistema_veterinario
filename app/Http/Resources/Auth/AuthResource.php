<?php

namespace App\Http\Resources\Auth;

use App\Domain\Entities\Users\User;
use App\Http\Resources\Companies\CompanyResource;
use App\Http\Resources\Roles\RoleResource;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class AuthResource extends JsonResource
{
    /**
     * @param  array  $resource  ['user' => User, 'token' => string]
     */
    public function __construct(array $resource)
    {
        parent::__construct($resource);
    }

    public static $wrap = 'auth';

    public function toArray(Request $request): array
    {
        /** @var User $user */
        $user = $this->resource['user'];
        $token = $this->resource['token'];

        return [
            'user' => [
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
                'active_company_id' => $user->getActiveCompanyId(),
                // 'active_company' => $user->getActiveCompany() ? new CompanyResource($user->getActiveCompany()) : null,
                'companies' => $user->getCompanies(),
                'modules' => $user->getActiveCompanyId()
                    ? \App\Models\Company::find($user->getActiveCompanyId())?->modules()->pluck('code')->toArray() ?? []
                    : [],
            ],
            'token' => $token,
            'token_type' => 'Bearer',
            'cashier' => $this->resource['cashier'] ?? null,
        ];

    }

    public function with(Request $request): array
    {
        return [
            'message' => 'Bienvenido de vuelta',
        ];
    }
}
