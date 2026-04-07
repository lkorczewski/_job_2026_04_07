<?php

declare(strict_types=1);

namespace App\Service\Api\Loader;

use App\Dto\CurrencyListDto;
use App\Dto\CurrencyRateDto;
use App\DependencyInjection\Compiler\NbpApiLoaderPass;
use App\Exception\Nbp\NbpApiException;
use JsonException;
use Symfony\Component\DependencyInjection\Attribute\AutoconfigureTag;

#[AutoconfigureTag(NbpApiLoaderPass::LOADER_TAG, ['format' => 'json'])]
class NbpJsonApiLoader implements NbpApiLoaderInterface
{
    public function     loadCurrencies(string $data): CurrencyListDto
    {
        $payload = $this->decode($data);
        $currencyList = $payload[0] ?? null;

        if (!is_array($currencyList)) {
            throw new NbpApiException('Invalid JSON payload for currencies list.');
        }

        return new CurrencyListDto(
            table: (string) ($currencyList['table'] ?? ''),
            no: (string) ($currencyList['no'] ?? ''),
            effectivedate: (string) ($currencyList['effectiveDate'] ?? ''),
            rates: array_map(
                static fn (array $rate): CurrencyRateDto => new CurrencyRateDto(
                    table: (string) ($currencyList['table'] ?? ''),
                    currency: (string) ($rate['currency'] ?? ''),
                    code: (string) ($rate['code'] ?? ''),
                    rates: [
                        (string) ($currencyList['effectiveDate'] ?? '') => $rate['mid'] ?? null,
                    ],
                ),
                array_values(array_filter($currencyList['rates'] ?? [], 'is_array')),
            ),
        );
    }

    public function loadRates(string $data): CurrencyRateDto
    {
        $payload = $this->decode($data);

        return new CurrencyRateDto(
            table: (string) ($payload['table'] ?? ''),
            currency: (string) ($payload['currency'] ?? ''),
            code: (string) ($payload['code'] ?? ''),
            rates: array_reduce(
                array_values(array_filter($payload['rates'] ?? [], 'is_array')),
                static function (array $rates, array $rate): array {
                    $rates[(string) ($rate['effectiveDate'] ?? '')] = $rate['mid'] ?? null;

                    return $rates;
                },
                [],
            ),
        );
    }

    /**
     * @return array<mixed>
     */
    private function decode(string $data): array
    {
        try {
            $payload = json_decode($data, true, 512, JSON_THROW_ON_ERROR);
        } catch (JsonException $exception) {
            throw new NbpApiException('Invalid JSON payload returned by NBP API.', 0, $exception);
        }

        if (!is_array($payload)) {
            throw new NbpApiException('Unexpected JSON payload returned by NBP API.');
        }

        return $payload;
    }
}
