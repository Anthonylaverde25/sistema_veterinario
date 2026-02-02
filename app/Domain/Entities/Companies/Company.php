<?php
declare(strict_types=1);
namespace App\Domain\Entities\Companies;

use App\Domain\Entities\Addresses\Address;
use App\Domain\Entities\Contacts\Contact;
use App\Domain\Entities\Companies\DTOs\{CreateCompanyData, UpdateCompanyData};
use App\Infrastructure\Persistence\Mappers\Address\AddressMapper;
use App\Infrastructure\Persistence\Mappers\Contact\ContactMapper;
use App\Models\Company as EloquentCompany;
use Illuminate\Support\Facades\Storage;

final class Company
{
    /**
     * @param Address[] $addresses
     * @param Contact[] $contacts
     */
    private function __construct(
        private readonly int|null $id,
        private readonly string $name,
        private readonly string $cif,
        private readonly ?string $website,
        private readonly ?string $brandColor,
        private mixed $logo = null,
        private readonly ?string $logoUrl = null,
        private mixed $favicon = null,
        private readonly ?string $faviconUrl = null,
        private readonly ?CompanySettings $settings = null,
        private readonly array $addresses = [],
        private readonly array $contacts = [],
    ) {
    }

    /**
     * Create a new Company entity
     * @param CreateCompanyData $data
     * @return Company
     */
    public static function create(CreateCompanyData $data): self
    {
        return new self(
            id: null,
            name: $data->name,
            cif: $data->cif,
            website: $data->website,
            brandColor: $data->brand_color,
            logo: $data->logo ?? null,
            favicon: $data->favicon ?? null,
            settings: null, // Settings created via domain event/service usually, or null on init
            addresses: $data->addresses,
            contacts: $data->contacts,
        );
    }

    /**
     * Update an existing Company entity
     * @param int $id
     * @param UpdateCompanyData $data
     * @return Company
     */
    public static function update(int $id, UpdateCompanyData $data): self
    {
        return new self(
            id: $id,
            name: $data->name,
            cif: $data->cif,
            website: $data->website,
            brandColor: $data->brand_color,
            logo: $data->logo,
            favicon: $data->favicon,
            settings: null, // Keep existing settings or load if needed
            addresses: [],
            contacts: [],
        );
    }

    /**
     * Convert Eloquent model to domain entity
     * @param EloquentCompany $company
     * @return Company
     */
    public static function fromPrimitives(EloquentCompany $company): self
    {
        return new self(
            id: $company->id,
            name: $company->name,
            cif: $company->cif,
            website: $company->website ?? null,
            brandColor: $company->brand_color ?? null,
            logoUrl: ($company->relationLoaded('logo') && $company->logo) ? asset(Storage::url($company->logo->path)) : null,
            faviconUrl: ($company->relationLoaded('favicon') && $company->favicon) ? asset(Storage::url($company->favicon->path)) : null,
            settings: ($company->relationLoaded('settings') && $company->settings) ? CompanySettings::fromPrimitives($company->settings) : null,
            addresses: $company->relationLoaded('addresses') ? $company->addresses->map(fn($addr) => AddressMapper::toDomain($addr))->toArray() : [],
            contacts: $company->relationLoaded('contacts') ? $company->contacts->map(fn($contact) => ContactMapper::toDomain($contact))->toArray() : [],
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

    public function getCif(): string
    {
        return $this->cif;
    }

    public function getWebsite(): ?string
    {
        return $this->website;
    }

    public function getBrandColor(): ?string
    {
        return $this->brandColor;
    }

    public function getLogo(): mixed
    {
        return $this->logo;
    }

    public function getLogoUrl(): ?string
    {
        return $this->logoUrl;
    }

    public function getFavicon(): mixed
    {
        return $this->favicon;
    }

    public function getFaviconUrl(): ?string
    {
        return $this->faviconUrl;
    }

    public function getSettings(): ?CompanySettings
    {
        return $this->settings;
    }

    /**
     * @return Address[]
     */
    public function getAddresses(): array
    {
        return $this->addresses;
    }

    /**
     * @return Contact[]
     */
    public function getContacts(): array
    {
        return $this->contacts;
    }
}
