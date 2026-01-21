<?php

namespace App\Http\Resources\BankAccounts;

use App\Domain\Entities\BankAccounts\BankAccount;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class BankAccountResource extends JsonResource
{
    public function __construct(BankAccount $resource)
    {
        parent::__construct($resource);
    }

    public static $wrap = 'bank_account';
    public function toArray(Request $request): array
    {
        $bankAccount = $this->resource;

        return [
            'id' => $bankAccount->getId(),
            'name' => $bankAccount->getName(),
            'account_holder' => $bankAccount->getAccountHolder(),
            'account_number' => $bankAccount->getAccountNumber(),
            'swift' => $bankAccount->getSwift(),
        ];
    }



}
