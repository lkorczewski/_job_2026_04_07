<?php

declare(strict_types=1);

namespace App\Dto;

readonly class CurrencyRateDto
{
    public function __construct(
        public string $table,
        public string $currency,
        public string $code,
        public array $rates,
    ) {}
}
