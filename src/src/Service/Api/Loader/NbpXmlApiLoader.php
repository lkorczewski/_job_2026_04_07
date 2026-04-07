<?php

declare(strict_types=1);

namespace App\Service\Api\Loader;

use App\Dto\CurrencyListDto;
use App\Dto\CurrencyRateDto;
use App\DependencyInjection\Compiler\NbpApiLoaderPass;
use App\Exception\Nbp\NbpApiException;
use SimpleXMLElement;
use Symfony\Component\DependencyInjection\Attribute\AutoconfigureTag;
use Throwable;

#[AutoconfigureTag(NbpApiLoaderPass::LOADER_TAG, ['format' => 'xml'])]
class NbpXmlApiLoader implements NbpApiLoaderInterface
{
    public function loadCurrencies(string $data): CurrencyListDto
    {
        $payload = $this->decode($data);
        $table = $payload->ExchangeRatesTable ?? null;

        if (!$table instanceof SimpleXMLElement) {
            throw new NbpApiException('Invalid XML payload for currencies list.');
        }

        $rates = [];
        foreach (($table->Rates->Rate ?? []) as $rate) {
            $rates[] = new CurrencyRateDto(
                table: (string) ($table->Table ?? ''),
                currency: (string) ($rate->Currency ?? ''),
                code: (string) ($rate->Code ?? ''),
                rates: [
                    (string) ($table->EffectiveDate ?? '') => isset($rate->Mid) ? (float) $rate->Mid : null,
                ],
            );
        }

        return new CurrencyListDto(
            table: (string) ($table->Table ?? ''),
            no: (string) ($table->No ?? ''),
            effectivedate: (string) ($table->EffectiveDate ?? ''),
            rates: $rates,
        );
    }

    public function loadRates(string $data): CurrencyRateDto
    {
        $payload = $this->decode($data);
        $rates = [];

        foreach (($payload->Rates->Rate ?? []) as $rate) {
            $rates[(string) ($rate->EffectiveDate ?? '')] = isset($rate->Mid) ? (float) $rate->Mid : null;
        }

        return new CurrencyRateDto(
            table: (string) ($payload->Table ?? ''),
            currency: (string) ($payload->Currency ?? ''),
            code: (string) ($payload->Code ?? ''),
            rates: $rates,
        );
    }

    private function decode(string $data): SimpleXMLElement
    {
        try {
            $payload = simplexml_load_string($data);
        } catch (Throwable $exception) {
            throw new NbpApiException('Invalid XML payload returned by NBP API.', 0, $exception);
        }

        if (!$payload instanceof SimpleXMLElement) {
            throw new NbpApiException('Unexpected XML payload returned by NBP API.');
        }

        return $payload;
    }
}
