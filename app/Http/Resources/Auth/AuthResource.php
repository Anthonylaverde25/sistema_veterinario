<?php

namespace App\Http\Resources\Auth;

use App\Domain\Entities\Users\User;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class AuthResource extends JsonResource
{
    /**
     * @param array $resource ['user' => User, 'token' => string]
     */
    public function __construct(array $resource)
    {
        parent::__construct($resource);
    }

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
                'status' => [
                    'value' => $user->getStatus()->value,
                    'label' => $user->getStatus()->label(),
                ],
                'is_active' => $user->isActive(),
                'needs_password_change' => $user->needsPasswordChange(),
            ],
            'token' => $token,
            'token_type' => 'Bearer',
        ];
    }
}
