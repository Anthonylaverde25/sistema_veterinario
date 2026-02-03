<?php
declare(strict_types=1);

namespace App\Application\PaymentMethods\UseCases;

use App\Domain\Entities\PaymentMethods\DTOs\UpdatePaymentMethodData;
use App\Domain\Entities\PaymentMethods\PaymentMethod;
use App\Domain\Interfaces\PaymentMethods\PaymentMethodRepositoryActionInterface;
use App\Domain\Interfaces\PaymentMethods\PaymentMethodRepositoryInterface;

final class UpdatePaymentMethodUseCase
{
    public function __construct(
        private readonly PaymentMethodRepositoryInterface $repositoryCrud,
        private readonly PaymentMethodRepositoryActionInterface $repositoryActions
    ) {
    }

    public function __invoke(int $id, UpdatePaymentMethodData $data): PaymentMethod
    {
        $currentPaymentMethod = $this->repositoryCrud->findByIdOrFail($id);
        $updatedPaymentMethod = $currentPaymentMethod->updateFrom($data);
        return $this->repositoryActions->update($updatedPaymentMethod);
    }
}
