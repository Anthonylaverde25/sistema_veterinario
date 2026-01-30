<?php

namespace App\Http\Resources\Contacts;

use App\Domain\Entities\Contacts\Contact;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class ContactResource extends JsonResource
{
    public function __construct($resource)
    {
        parent::__construct($resource);
    }

    public static $wrap = 'contact';

    public function toArray(Request $request): array
    {
        $contact = $this->resource;

        // Handle Eloquent model
        if ($contact instanceof \App\Models\Contact) {
            return [
                'id' => $contact->id,
                'email' => $contact->email,
                'phone' => $contact->phone,
                'default' => $contact->default,
            ];
        }

        // Handle Domain Entity
        return [
            'id' => $contact->getId(),
            'email' => $contact->getEmail(),
            'phone' => $contact->getPhone(),
            'default' => $contact->getDefault(),
        ];
    }
}
