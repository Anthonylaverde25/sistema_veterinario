<?php
declare(strict_types=1);

namespace App\Application\PaymentMethods\UseCases;

use App\Domain\Entities\PaymentMethods\PaymentMethod;
use App\Domain\Interfaces\PaymentMethods\PaymentMethodRepositoryInterface;

final class ShowPaymentMethodUseCase
{
    public function __construct(
        private readonly PaymentMethodRepositoryInterface $repository
    ) {
    }

    public function __invoke(int $id): PaymentMethod
    {
        return $this->repository->show($id);
    }
}
