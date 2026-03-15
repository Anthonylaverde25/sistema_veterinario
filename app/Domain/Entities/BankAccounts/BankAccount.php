<?php

declare(strict_types=1);

namespace App\Domain\Entities\BankAccounts;

use App\Domain\Entities\BankAccounts\DTOs\CreateBankAccountData;
use App\Domain\Entities\BankAccounts\DTOs\UpdateBankAccountData;
use App\Models\BankAccount as EloquentBankAccount;

final class BankAccount
{
    private function __construct(
        private readonly ?int $id,
        private readonly string $name,
        private readonly string $accountHolder,
        private readonly string $accountNumber,
        private readonly ?string $swift,
        private readonly bool $default,
        private readonly ?int $bankableId,
        private readonly ?string $bankableType,
    ) {}

    /**
     * Create a new BankAccount entity
     */
    public static function create(CreateBankAccountData $data): self
    {
        return new self(
            id: null,
            name: $data->name,
            accountHolder: $data->accountHolder,
            accountNumber: $data->accountNumber,
            swift: $data->swift,
            default: $data->isDefault,
            bankableId: null,
            bankableType: null,
        );
    }

    /**
     * Update an existing BankAccount entity
     */
    public static function update(int $id, UpdateBankAccountData $data): self
    {
        return new self(
            id: $id,
            name: $data->name,
            accountHolder: $data->accountHolder,
            accountNumber: $data->accountNumber,
            swift: $data->swift,
            default: $data->isDefault,
            bankableId: null,
            bankableType: null,
        );
    }

    /**
     * Convert Eloquent model to domain entity
     */
    public static function fromPrimitives(EloquentBankAccount $bankAccount): self
    {
        return new self(
            id: $bankAccount->id,
            name: $bankAccount->name,
            accountHolder: $bankAccount->account_holder,
            accountNumber: $bankAccount->account_number,
            swift: $bankAccount->swift,
            default: $bankAccount->default ?? false,
            bankableId: $bankAccount->bankable_id,
            bankableType: $bankAccount->bankable_type,
        );
    }

    // Getters
    public function getId(): ?int
    {
        return $this->id;
    }

    public function getName(): string
    {
        return $this->name;
    }

    public function getAccountHolder(): string
    {
        return $this->accountHolder;
    }

    public function getAccountNumber(): string
    {
        return $this->accountNumber;
    }

    public function getSwift(): ?string
    {
        return $this->swift;
    }

    public function getDefault(): bool
    {
        return $this->default;
    }

    public function getBankableId(): ?int
    {
        return $this->bankableId;
    }

    public function getBankableType(): ?string
    {
        return $this->bankableType;
    }
}
