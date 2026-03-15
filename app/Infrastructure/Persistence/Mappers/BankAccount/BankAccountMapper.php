<?php

namespace App\Infrastructure\Persistence\Mappers\BankAccount;

use App\Domain\Entities\BankAccounts\BankAccount;
use App\Models\BankAccount as EloquentBankAccount;

class BankAccountMapper
{
    public static function toDomain(EloquentBankAccount $eloquentBankAccount): BankAccount
    {
        return BankAccount::fromPrimitives(
            $eloquentBankAccount
        );
    }

    public static function toEloquent(BankAccount $bankAccount): array
    {
        return [
            'name' => $bankAccount->getName(),
            'account_holder' => $bankAccount->getAccountHolder(),
            'account_number' => $bankAccount->getAccountNumber(),
            'swift' => $bankAccount->getSwift(),
            'default' => $bankAccount->getDefault(),
            'bankable_id' => $bankAccount->getBankableId(),
            'bankable_type' => $bankAccount->getBankableType(),
        ];
    }
}
