<?php

namespace App\Domain\Interfaces\PaymentMethods;

use App\Domain\Entities\PaymentMethods\PaymentMethod;
use Illuminate\Pagination\LengthAwarePaginator;

interface PaymentMethodRepositoryInterface
{
    public function index(): array;
    public function create(PaymentMethod $paymentMethod): PaymentMethod;
    public function show(int $id): PaymentMethod;

    public function update(PaymentMethod $paymentMethod): PaymentMethod;
    public function findByIdOrFail(int $id): PaymentMethod;
    public function getByCompanyId(int $companyId): array;
}
