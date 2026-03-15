<?php

namespace App\Application\Partner\UseCases;

use App\Domain\Entities\Partner\DTOs\UpdatePartnerData;
use App\Domain\Interfaces\Partner\PartnerRepositoryInterface;

class PromotePartnerToClientUseCase
{
    public function __construct(
        private readonly PartnerRepositoryInterface $repository
    ) {}

    public function execute(int $partnerId, ?string $vatNumber = null, ?string $cif = null, ?string $type = null, ?array $addressData = null): void
    {
        $partner = $this->repository->show($partnerId);
        if (! $partner) {
            return;
        }

        // 1. Obtener roles actuales
        $rolesCollection = $partner->getRoles();
        $currentRoles = [];
        
        foreach ($rolesCollection as $role) {
            $roleKey = is_object($role) ? ($role->role ?? null) : ($role['role'] ?? null);
            if ($roleKey) {
                $currentRoles[] = $roleKey;
            }
        }

        $isProspect = in_array('prospect', $currentRoles);

        // 2. Preparar nuevas direcciones si se proporcionan
        $newAddresses = null;
        if ($addressData && !empty($addressData['street'])) {
            $existingAddress = $partner->getAddresses()->where('default', true)->first();
            $newAddresses = [
                [
                    'id' => $existingAddress?->id,
                    'street' => $addressData['street'],
                    'city' => $addressData['city'] ?? '',
                    'state' => $addressData['state'] ?? '',
                    'postal_code' => $addressData['postal_code'] ?? '',
                    'country' => $addressData['country'] ?? 'España',
                    'default' => true,
                ]
            ];
        }

        if ($isProspect) {
            // 3. Reemplazar 'prospect' por 'client'
            $newRoles = array_values(array_filter($currentRoles, fn($r) => $r !== 'prospect'));
            if (!in_array('client', $newRoles)) {
                $newRoles[] = 'client';
            }

            // 4. Preparar datos de actualización
            $updateData = new UpdatePartnerData(
                vat_number: $vatNumber ?: $partner->getVatNumber(),
                cif: $cif ?: $partner->getCif(),
                roles: $newRoles,
                addresses: $newAddresses,
                type: $type ? \App\Domain\Enums\PartnerType::tryFrom($type) : $partner->getType()
            );

            // 5. Ejecutar actualización
            $this->repository->update($partner->updateFrom($updateData));
        } else if ($vatNumber || $cif || $type || $newAddresses) {
            // Si ya no es prospecto pero se enviaron nuevos datos
            $updateData = new UpdatePartnerData(
                vat_number: $vatNumber ?: $partner->getVatNumber(),
                cif: $cif ?: $partner->getCif(),
                addresses: $newAddresses,
                type: $type ? \App\Domain\Enums\PartnerType::tryFrom($type) : $partner->getType()
            );
            $this->repository->update($partner->updateFrom($updateData));
        }
    }
}
