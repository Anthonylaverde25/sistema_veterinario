<?php

namespace App\Http\Resources\Partner;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class PartnerResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'company_id' => $this->company_id,
            'name' => $this->name,
            'comercial_name' => $this->comercial_name,
            'vat_number' => $this->vat_number,
            'cif' => $this->cif,
            'payment_method_id' => $this->payment_method_id,
            'roles' => $this->roles->map(fn($role) => [
                'role' => $role->role,
                'status' => $role->status,
            ]),
            'addresses' => $this->addresses, // Can be resources too if needed
            'contacts' => $this->contacts,
        ];
    }
}
