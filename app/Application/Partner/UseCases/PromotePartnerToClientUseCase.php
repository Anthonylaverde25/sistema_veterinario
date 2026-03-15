<?php

namespace App\Application\Partner\UseCases;

use App\Domain\Entities\Partner\DTOs\UpdatePartnerData;
use App\Domain\Interfaces\Partner\PartnerRepositoryInterface;

class PromotePartnerToClientUseCase
{
    public function __construct(
        private readonly PartnerRepositoryInterface $repository
    ) {}

    public function execute(int $partnerId, ?string $vatNumber = null, ?string $cif = null): void
    {
        $partner = $this->repository->show($partnerId);
        if (! $partner) {
            return;
        }

        // 1. Obtener roles actuales
        $rolesCollection = $partner->getRoles();
        $currentRoles = [];
        
        // Handle potential variations in roles data structure
        foreach ($rolesCollection as $role) {
            $roleKey = is_object($role) ? ($role->role ?? null) : ($role['role'] ?? null);
            if ($roleKey) {
                $currentRoles[] = $roleKey;
            }
        }

        $isProspect = in_array('prospect', $currentRoles);

        if ($isProspect) {
            // 2. Reemplazar 'prospect' por 'client'
            $newRoles = array_values(array_filter($currentRoles, fn($r) => $r !== 'prospect'));
            if (!in_array('client', $newRoles)) {
                $newRoles[] = 'client';
            }

            // 3. Preparar datos de actualización
            $updateData = new UpdatePartnerData(
                vat_number: $vatNumber ?: $partner->getVatNumber(),
                cif: $cif ?: $partner->getCif(),
                roles: $newRoles
            );

            // 4. Ejecutar actualización
            $this->repository->update($partner->updateFrom($updateData));
        } else if ($vatNumber || $cif) {
            // Si ya no es prospecto pero se enviaron datos fiscales, actualizarlos si faltan
            $updateData = new UpdatePartnerData(
                vat_number: $vatNumber ?: $partner->getVatNumber(),
                cif: $cif ?: $partner->getCif()
            );
            $this->repository->update($partner->updateFrom($updateData));
        }
    }
}
