<?php
declare(strict_types=1);

namespace App\Application\UseCases\PaymentMethods;

use App\Domain\Interfaces\PaymentMethods\PaymentMethodRepositoryInterface;

final class IndexPaymentMethodsUseCase
{
    public function __construct(
        private readonly PaymentMethodRepositoryInterface $repository
    ) {
    }

    public function __invoke(): array
    {
        return $this->repository->index();
    }


}
