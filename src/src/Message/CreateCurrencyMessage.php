<?php

declare(strict_types=1);

namespace App\Message;

use App\Dto\CurrencyRateDto;

readonly class CreateCurrencyMessage
{
    public function __construct(
        public CurrencyRateDto $currencyRate,
    ) {}
}
