<?php

declare(strict_types=1);

namespace App\Service\Api;

use App\Dto\CurrencyListDto;
use App\Dto\CurrencyRateDto;
use App\Enum\NbpResponseFormat;
use App\Service\Api\Loader\NbpApiLoaderInterface;
use DateTimeInterface;

interface NbpApiInterface
{
    public const string LOAD_CURRENCIES_URI = '/api/exchangerates/tables/A';
    public const string LOAD_RATES_URI = '/api/exchangerates/rates/A';

    public function addLoader(NbpApiLoaderInterface $loader, NbpResponseFormat $format): void;
    public function getLoader(NbpResponseFormat $format): ?NbpApiLoaderInterface;
    public function loadCurrencies(NbpResponseFormat $format): CurrencyListDto;

    public function loadRates(
        NbpResponseFormat $format,
        string $code,
        DateTimeInterface $dateFrom,
        DateTimeInterface $dateTo
    ): ?CurrencyRateDto;
}