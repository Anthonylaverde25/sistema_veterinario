<?php

namespace App\Infrastructure\Persistence\Mappers\Contact;

use App\Domain\Entities\Contacts\Contact;
use App\Models\Contact as EloquentContact;

class ContactMapper
{
    public static function toDomain(EloquentContact $eloquentContact): Contact
    {
        return Contact::fromPrimitives($eloquentContact);
    }

    public static function toEloquent(Contact $contact): array
    {
        return [
            'email' => $contact->getEmail(),
            'phone' => $contact->getPhone(),
            'contactable_id' => $contact->getContactableId(),
            'contactable_type' => $contact->getContactableType(),
            'default' => $contact->getDefault(),
        ];
    }
}
