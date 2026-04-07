<?php

declare(strict_types=1);

namespace App\Service\Api\Loader;

use App\Dto\CurrencyListDto;
use App\Dto\CurrencyRateDto;

interface NbpApiLoaderInterface
{
    public function loadCurrencies(string $data): CurrencyListDto;
    public function loadRates(string $data): CurrencyRateDto;
}