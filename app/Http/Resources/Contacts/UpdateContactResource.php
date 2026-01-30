<?php

namespace App\Http\Resources\Contacts;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class UpdateContactResource extends JsonResource
{
    public static $wrap = 'contact';

    public function toArray(Request $request): array
    {
        $contact = $this->resource;

        return [
            'id' => $contact->getId(),
            'email' => $contact->getEmail(),
            'phone' => $contact->getPhone(),
            'default' => $contact->getDefault(),
        ];
    }

    public function with(Request $request): array
    {
        return [
            'message' => 'Contacto actualizado exitosamente',
        ];
    }
}
