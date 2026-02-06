<?php

namespace App\Application\PaymentMethods\Services;

use App\Application\PaymentMethods\UseCases\CreatePaymentMethodUseCase;
use App\Application\PaymentMethods\UseCases\DeletePaymentMethodUseCase;
use App\Application\PaymentMethods\UseCases\IndexPaymentMethodsUseCase;
use App\Application\PaymentMethods\UseCases\ShowPaymentMethodUseCase;
use App\Application\PaymentMethods\UseCases\TogglePaymentMethodStatusUseCase;
use App\Application\PaymentMethods\UseCases\UpdatePaymentMethodUseCase;
use App\Domain\Entities\PaymentMethods\DTOs\CreatePaymentMethodData;
use App\Domain\Entities\PaymentMethods\DTOs\UpdatePaymentMethodData;

class PaymentMethodService
{
    public function __construct(
        public readonly IndexPaymentMethodsUseCase $indexPaymentMethodsUseCase,
        public readonly ShowPaymentMethodUseCase $showPaymentMethodUseCase,
        public readonly CreatePaymentMethodUseCase $createPaymentMethodUseCase,
        public readonly UpdatePaymentMethodUseCase $updatePaymentMethodUseCase,
        public readonly DeletePaymentMethodUseCase $deletePaymentMethodUseCase,
        public readonly TogglePaymentMethodStatusUseCase $togglePaymentMethodStatusUseCase
    ) {
    }


    public function index(): array
    {
        return ($this->indexPaymentMethodsUseCase)();
    }

    public function show(int $id)
    {
        return ($this->showPaymentMethodUseCase)($id);
    }

    public function create(CreatePaymentMethodData $data)
    {
        return ($this->createPaymentMethodUseCase)($data);
    }

    public function update(int $id, UpdatePaymentMethodData $data)
    {
        return ($this->updatePaymentMethodUseCase)($id, $data);
    }

    public function delete(int $id): bool
    {
        return ($this->deletePaymentMethodUseCase)($id);
    }

    public function toggleStatus(int $id): bool
    {
        return $this->togglePaymentMethodStatusUseCase->execute($id);
    }
}
