<?php
declare(strict_types=1);
namespace App\Domain\Entities\BankAccounts;


use App\Domain\Entities\BankAccounts\DTOs\{CreateBankAccountData, UpdateBankAccountData};
use App\Models\BankAccount as EloquentBankAccount;

final class BankAccount
{
    private function __construct(
        private int|null $id,
        private string $name,
        private string $accountHolder,
        private string $accountNumber,
        private string|null $swift,

    ) {
    }


    /**
     * Summary of create
     * @param CreateBankAccountData $data
     * @return BankAccount
     * The object itself is responsible for validating the data at the moment of creation, prior to data persistence
     * this way we ensure that our entity is mapped correctly
     */
    public static function create(CreateBankAccountData $data): self
    {
        return new self(
            id: null,
            name: $data->name,
            accountHolder: $data->accountHolder,
            accountNumber: $data->accountNumber,
            swift: $data->swift,
        );
    }

    /**
     * Summary of update
     * @param UpdateBankAccountData $data
     * @return BankAccount
     * The object itself is responsible for validating the data at the moment of updating, prior to data persistence
     * this way we ensure that our entity is mapped correctly
     */

    public static function update(int $id, UpdateBankAccountData $data): self
    {
        return new self(
            id: $id,
            name: $data->name,
            accountHolder: $data->accountHolder,
            accountNumber: $data->accountNumber,
            swift: $data->swift,
        );
    }


    /**
     * The idea of this method is to convert an Eloquent model to a domain entity
     * @return BankAccount
     */
    public static function fromPrimitives(EloquentBankAccount $bankAccount): self
    {
        return new self(
            id: $bankAccount->id,
            name: $bankAccount->name,
            accountHolder: $bankAccount->account_holder,
            accountNumber: $bankAccount->account_number,
            swift: $bankAccount->swift
        );
    }


    public function getId(): int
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

    // Setters
    public function setName(string $name): void
    {
        $this->name = $name;
    }

    public function setAccountHolder(string $accountHolder): void
    {
        $this->accountHolder = $accountHolder;
    }

    public function setAccountNumber(string $accountNumber): void
    {
        $this->accountNumber = $accountNumber;
    }

    public function setSwift(?string $swift): void
    {
        $this->swift = $swift;
    }
}
