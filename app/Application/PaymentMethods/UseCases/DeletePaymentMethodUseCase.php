<?php
declare(strict_types=1);

namespace App\Application\PaymentMethods\UseCases;

use App\Domain\Interfaces\PaymentMethods\PaymentMethodRepositoryActionInterface;

final class DeletePaymentMethodUseCase
{
    public function __construct(
        private readonly PaymentMethodRepositoryActionInterface $repository
    ) {
    }

    public function __invoke(int $id): bool
    {
        return $this->repository->delete($id);
    }
}
