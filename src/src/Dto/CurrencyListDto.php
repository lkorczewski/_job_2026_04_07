<?php

declare(strict_types=1);

namespace App\Dto;

readonly class CurrencyListDto
{
    public function __construct(
        public string $table,
        public string $no,
        public string $effectivedate,
        public array $rates,
    ) {}
}
