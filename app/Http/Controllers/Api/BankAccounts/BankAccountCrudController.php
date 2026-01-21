<?php

namespace App\Http\Controllers\Api\BankAccounts;

use App\Application\BankAccounts\UseCases\service\BankAccountService;
use App\Domain\Entities\BankAccounts\DTOs\CreateBankAccountData;
use App\Domain\Entities\BankAccounts\DTOs\UpdateBankAccountData;
use App\Http\Controllers\Controller;
use App\Http\Requests\BankAccounts\StoreBankAccountRequest;
use App\Http\Requests\BankAccounts\UpdateBankAccountRequest;
use App\Http\Resources\BankAccounts\BankAccountResource;
use App\Http\Resources\BankAccounts\BankAccountCollection;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class BankAccountCrudController extends Controller
{
    public function __construct(
        private readonly BankAccountService $service
    ) {
    }

    public function index(Request $request): BankAccountCollection
    {
        $perPage = (int) $request->get('per_page', 15);
        $bankAccounts = $this->service->index($perPage);

        return new BankAccountCollection($bankAccounts);
    }

    public function store(StoreBankAccountRequest $request): JsonResponse
    {
        $data = CreateBankAccountData::fromArray($request->validated());
        $bankAccount = $this->service->create($data);

        return (new BankAccountResource($bankAccount))
            ->response()
            ->setStatusCode(201);
    }

    public function show(int $id): BankAccountResource
    {
        $bankAccount = $this->service->show($id);

        return new BankAccountResource($bankAccount);
    }

    public function update(UpdateBankAccountRequest $request, int $id): BankAccountResource
    {
        $data = UpdateBankAccountData::fromArray($request->validated());
        $bankAccount = $this->service->update($id, $data);
        return new BankAccountResource($bankAccount);
    }


    public function destroy(int $id): JsonResponse
    {
        $this->service->delete($id);

        return response()->json([
            'message' => 'Bank account deleted successfully'
        ], 200);
    }
}
