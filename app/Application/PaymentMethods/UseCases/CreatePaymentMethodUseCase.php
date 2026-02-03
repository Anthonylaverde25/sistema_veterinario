<?php
declare(strict_types=1);

namespace App\Application\PaymentMethods\UseCases;

use App\Domain\Entities\PaymentMethods\DTOs\CreatePaymentMethodData;
use App\Domain\Entities\PaymentMethods\PaymentMethod;
use App\Domain\Interfaces\PaymentMethods\PaymentMethodRepositoryActionInterface;

final class CreatePaymentMethodUseCase
{
    public function __construct(
        private readonly PaymentMethodRepositoryActionInterface $repository
    ) {
    }

    public function __invoke(CreatePaymentMethodData $data): PaymentMethod
    {
        $paymentMethod = PaymentMethod::create($data);
        return $this->repository->create($paymentMethod);
    }
}
