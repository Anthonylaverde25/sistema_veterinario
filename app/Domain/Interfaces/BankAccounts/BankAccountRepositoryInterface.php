<?php

namespace App\Domain\Interfaces\BankAccounts;

use App\Domain\Entities\BankAccounts\BankAccount;
use App\Models\BankAccount as BankAccountModel;
use Illuminate\Pagination\LengthAwarePaginator;

interface BankAccountRepositoryInterface
{
    public function index(int $perPage = 15): LengthAwarePaginator;

    public function show(int $id): BankAccount;

    public function create(BankAccount $bankAccount): BankAccount;

    public function findByIdOrFail(int $id): BankAccount;

    public function paginate(int $perPage = 15): array;

    public function update(BankAccount $bankAccount): BankAccount;

    public function delete(int $id): bool;

    public function toModel(BankAccount $bankAccount): BankAccountModel;

    public function toEntity(BankAccountModel $model): BankAccount;
}
