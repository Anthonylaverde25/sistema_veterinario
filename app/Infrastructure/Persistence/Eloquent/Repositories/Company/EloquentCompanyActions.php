<?php

namespace App\Infrastructure\Persistence\Eloquent\Repositories\Company;

use App\Domain\Entities\Addresses\Address;
use App\Domain\Entities\BankAccounts\BankAccount;
use App\Domain\Entities\Contacts\Contact;
use App\Domain\Interfaces\Companies\CompanyRepositoryActionInterface;
use App\Infrastructure\Persistence\Eloquent\Repositories\EloquentBankAccountRepository;
use App\Models\Address as EloquentAddress;
use App\Models\Contact as EloquentContact;
use App\Models\Company as EloquentCompany;
use App\Models\BankAccount as EloquentBankAccount;
use App\Models\User;
use Illuminate\Support\Facades\Auth;

class EloquentCompanyActions implements CompanyRepositoryActionInterface
{
    public function changeActiveCompany(int $companyId): void
    {
        /** @var User $user */
        $user = Auth::user();

        if ($user) {
            $user->active_company_id = $companyId;
            $user->save();
        }
    }

    public function addCompanyAddress(int $companyId, Address $data): Address
    {
        $EloquentCompany = EloquentCompany::findOrFail($companyId);
        $createdAddress = $EloquentCompany->addresses()->create($data->toPrimitives());
        return $createdAddress->toEntity();
    }

    public function addCompanyContact(int $companyId, Contact $data): Contact
    {
        $EloquentCompany = EloquentCompany::findOrFail($companyId);
        $createdContact = $EloquentCompany->contacts()->create([
            'email' => $data->getEmail(),
            'phone' => $data->getPhone(),
        ]);
        return Contact::fromPrimitives($createdContact);
    }

    public function addCompanyBankAccount(BankAccount $data): BankAccount
    {
        // Recueramos la empresa activa
        $company = EloquentCompany::findOrFail(Auth::user()->active_company_id);
        $createdBankAccount = $company->bankAccounts()->create([
            'name' => $data->getName(),
            'account_holder' => $data->getAccountHolder(),
            'account_number' => $data->getAccountNumber(),
            'swift' => $data->getSwift(),
            'default' => $data->getDefault(),
        ]);

        return BankAccount::fromPrimitives($createdBankAccount);
    }

    public function changeDefaultAddress(int $addressId): void
    {
        // Desmarcar cualquier otra por defecto dentro de la empresa activa
        EloquentAddress::forActiveCompany()
            ->where('id', '!=', $addressId)
            ->update(['default' => false]);

        // Marcar la seleccionada como default (Triggering Model Events)
        $address = EloquentAddress::forActiveCompany()->findOrFail($addressId);
        $address->update(['default' => true]);
    }

    public function changeDefaultContact(int $contactId): void
    {
        // Desmarcar cualquier otro por defecto dentro de la empresa activa
        EloquentContact::forActiveCompany()
            ->where('id', '!=', $contactId)
            ->update(['default' => false]);

        // Marcar el seleccionado como default (Triggering Model Events)
        $contact = EloquentContact::forActiveCompany()->findOrFail($contactId);
        $contact->update(['default' => true]);
    }
}
