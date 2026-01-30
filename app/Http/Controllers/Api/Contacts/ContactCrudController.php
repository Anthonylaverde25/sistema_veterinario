<?php

namespace App\Http\Controllers\Api\Contacts;

use App\Application\Contacts\Services\ContactService;
use App\Domain\Entities\Contacts\DTOs\UpdateContactData;
use App\Http\Controllers\Controller;
use App\Http\Requests\Contacts\UpdateContactRequest;
use App\Http\Resources\Contacts\ContactResource;
use App\Http\Resources\Contacts\UpdateContactResource;
use Illuminate\Http\JsonResponse;

class ContactCrudController extends Controller
{
    public function __construct(
        private readonly ContactService $service
    ) {
    }

    public function show(int $id): JsonResponse
    {
        $contact = $this->service->show($id);
        return (new ContactResource($contact))->response();
    }

    public function update(UpdateContactRequest $request, int $id): JsonResponse
    {
        $data = UpdateContactData::fromArray($request->validated());
        $contact = $this->service->update($id, $data);
        return (new UpdateContactResource($contact))->response();
    }
}
