<?php
declare(strict_types=1);
namespace App\Domain\Entities\BankAccounts\DTOs;

final readonly class CreateBankAccountData
{
    public function __construct(
        public string $name,
        public string $accountHolder,
        public string $accountNumber,
        public ?string $swift,
    ) {
    }


    public static function fromArray(array $data): self
    {
        return new self(
            name: $data['name'],
            accountHolder: $data['account_holder'],
            accountNumber: $data['account_number'],
            swift: $data['swift'] ?? null,
        );
    }


    public function toArray(): array
    {
        return [
            'name' => $this->name,
            'account_holder' => $this->accountHolder,
            'account_number' => $this->accountNumber,
            'swift' => $this->swift,
        ];
    }
}
