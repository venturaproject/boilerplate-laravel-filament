<?php

declare(strict_types=1);

namespace App\Domain\Product\Exception;

use App\Domain\Product\ValueObject\Sku;
use App\Domain\Shared\Exception\BusinessRuleException;

final class DuplicateSkuException extends BusinessRuleException
{
    public function __construct(Sku $sku)
    {
        parent::__construct("A product with SKU \"{$sku}\" already exists");
    }
}
