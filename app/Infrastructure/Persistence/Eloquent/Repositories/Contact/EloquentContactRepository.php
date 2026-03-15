<?php

namespace App\Infrastructure\Persistence\Eloquent\Repositories\Contact;

use App\Domain\Entities\Contacts\Contact;
use App\Domain\Interfaces\Contacts\ContactRepositoryInterface;
use App\Infrastructure\Persistence\Mappers\Contact\ContactMapper;
use App\Models\Contact as EloquentContact;
use Illuminate\Pagination\LengthAwarePaginator;

class EloquentContactRepository implements ContactRepositoryInterface
{
    public function index(int $perPage = 15): LengthAwarePaginator
    {
        return EloquentContact::ForActiveCompany()->paginate($perPage)
            ->through(fn ($contact) => Contact::fromPrimitives($contact));
    }

    public function show(int $id): Contact
    {
        $eloquentContact = EloquentContact::findOrFail($id);

        return ContactMapper::toDomain($eloquentContact);
    }

    public function create(Contact $contact): Contact
    {
        $eloquentContact = EloquentContact::create(ContactMapper::toEloquent($contact));

        return $this->toEntity($eloquentContact);
    }

    public function update(Contact $contact): Contact
    {
        $eloquentContact = EloquentContact::findOrFail($contact->getId());
        $eloquentContact->update(ContactMapper::toEloquent($contact));

        return ContactMapper::toDomain($eloquentContact);
    }

    public function findByIdOrFail(int $id): Contact
    {
        $model = EloquentContact::findOrFail($id);

        return $this->toEntity($model);
    }

    public function paginate(int $perPage = 15): array
    {
        $paginator = EloquentContact::ForActiveCompany()->paginate($perPage);

        return [
            'data' => $paginator->items(),
            'meta' => [
                'current_page' => $paginator->currentPage(),
                'last_page' => $paginator->lastPage(),
                'per_page' => $paginator->perPage(),
                'total' => $paginator->total(),
            ],
        ];
    }

    public function delete(int $id): bool
    {
        return EloquentContact::destroy($id) > 0;
    }

    public function toModel(Contact $contact): EloquentContact
    {
        $attributes = $this->contactToArray($contact);

        if ($contact->getId()) {
            $model = EloquentContact::find($contact->getId());
            $model?->fill($attributes);

            return $model ?? new EloquentContact($attributes);
        }

        return new EloquentContact($attributes);
    }

    public function toEntity(EloquentContact $model): Contact
    {
        return Contact::fromPrimitives($model);
    }

    private function contactToArray(Contact $contact): array
    {
        return [
            'email' => $contact->getEmail(),
            'phone' => $contact->getPhone(),
            'contactable_id' => $contact->getContactableId(),
            'contactable_type' => $contact->getContactableType(),
        ];
    }
}
