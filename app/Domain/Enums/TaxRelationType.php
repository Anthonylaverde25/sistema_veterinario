<?php

namespace App\Domain\Enums;

enum TaxRelationType: string
{
    case SALE = 'sale';
    case PURCHASE = 'purchase';
}
