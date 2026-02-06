<?php

namespace App\Application\PaymentMethods\UseCases;

use App\Domain\Interfaces\PaymentMethods\PaymentMethodRepositoryInterface;
use App\Domain\Interfaces\PaymentMethods\PaymentMethodRepositoryActionInterface;
use Illuminate\Database\Eloquent\ModelNotFoundException;

class TogglePaymentMethodStatusUseCase
{
    public function __construct(
        private PaymentMethodRepositoryActionInterface $repositoryAction,
        private PaymentMethodRepositoryInterface $repository
    ) {
    }

    public function execute(int $id): bool
    {
        $paymentMethod = $this->repository->show($id);

        if (!$paymentMethod) {
            throw new ModelNotFoundException("Payment Method not found with id {$id}");
        }

        $newStatus = !$paymentMethod->isActive();

        return $this->repositoryAction->changeStatus($id, $newStatus);
    }
}
