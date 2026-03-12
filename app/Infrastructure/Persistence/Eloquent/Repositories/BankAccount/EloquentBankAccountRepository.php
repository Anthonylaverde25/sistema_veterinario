<?php

namespace App\Infrastructure\Persistence\Eloquent\Repositories\BankAccount;

use App\Domain\Interfaces\BankAccounts\BankAccountRepositoryInterface;
use App\Domain\Entities\BankAccounts\BankAccount;
use App\Infrastructure\Persistence\Mappers\BankAccount\BankAccountMapper;
use App\Models\BankAccount as EloquentBankAccount;
use Illuminate\Pagination\LengthAwarePaginator;

class EloquentBankAccountRepository implements BankAccountRepositoryInterface
{

    public function index(int $perPage = 15): LengthAwarePaginator
    {
        return EloquentBankAccount::ForActiveCompany()->paginate($perPage)
            ->through(fn($ba) => BankAccount::fromPrimitives($ba));
    }

    public function show(int $id): BankAccount
    {
        $eloquentBankAccount = EloquentBankAccount::findOrFail($id);
        return BankAccountMapper::toDomain($eloquentBankAccount);

    }

    public function create(BankAccount $bankAccount): BankAccount
    {
        $eloquentBankAccount = EloquentBankAccount::create(BankAccountMapper::toEloquent($bankAccount));
        return $this->toEntity($eloquentBankAccount);
    }

    public function update(BankAccount $bankAccount): BankAccount
    {

        $eloquentBankAccount = EloquentBankAccount::findOrFail($bankAccount->getId());
        $eloquentBankAccount->update(BankAccountMapper::toEloquent($bankAccount));
        return BankAccountMapper::toDomain($eloquentBankAccount);
    }




    public function findByIdOrFail(int $id): BankAccount
    {
        $model = EloquentBankAccount::findOrFail($id);
        return $this->toEntity($model);
    }



    public function paginate(int $perPage = 15): array
    {
        $paginator = EloquentBankAccount::ForActiveCompany()->paginate($perPage);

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
        return EloquentBankAccount::destroy($id) > 0;
    }

    public function toModel(BankAccount $bankAccount): EloquentBankAccount
    {
        $attributes = $this->bankAccountToArray($bankAccount);

        if ($bankAccount->getId()) {
            $model = EloquentBankAccount::find($bankAccount->getId());
            $model?->fill($attributes);
            return $model ?? new EloquentBankAccount($attributes);
        }

        return new EloquentBankAccount($attributes);
    }

    public function toEntity(EloquentBankAccount $model): BankAccount
    {
        return BankAccount::fromPrimitives($model);
    }

    private function bankAccountToArray(BankAccount $bankAccount): array
    {
        return [
            'name' => $bankAccount->getName(),
            'account_holder' => $bankAccount->getAccountHolder(),
            'account_number' => $bankAccount->getAccountNumber(),
            'swift' => $bankAccount->getSwift(),
        ];
    }
}
