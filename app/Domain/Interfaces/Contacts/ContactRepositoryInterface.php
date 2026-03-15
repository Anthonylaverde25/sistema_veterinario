<?php

namespace App\Domain\Interfaces\Contacts;

use App\Domain\Entities\Contacts\Contact;
use App\Models\Contact as ContactModel;
use Illuminate\Pagination\LengthAwarePaginator;

interface ContactRepositoryInterface
{
    public function index(int $perPage = 15): LengthAwarePaginator;

    public function show(int $id): Contact;

    public function create(Contact $contact): Contact;

    public function findByIdOrFail(int $id): Contact;

    public function paginate(int $perPage = 15): array;

    public function update(Contact $contact): Contact;

    public function delete(int $id): bool;

    public function toModel(Contact $contact): ContactModel;

    public function toEntity(ContactModel $model): Contact;
}
