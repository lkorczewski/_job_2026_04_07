<?php

declare(strict_types=1);

namespace App\Service\Api;

use App\Dto\CurrencyListDto;
use App\Dto\CurrencyRateDto;
use App\Enum\NbpResponseFormat;
use App\Exception\Nbp\NbpApiException;
use App\Service\Api\Loader\NbpApiLoaderInterface;
use DateTimeImmutable;
use DateTimeInterface;
use LogicException;
use Throwable;
use Psr\Cache\CacheItemPoolInterface;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Contracts\HttpClient\HttpClientInterface;

class NbpApi implements NbpApiInterface
{
    private const string BASE_URI = 'https://api.nbp.pl';

    /** @var array<string, NbpApiLoaderInterface> */
    private array $loaders = [];

    public function __construct(
        private readonly HttpClientInterface $httpClient,
        private readonly CacheItemPoolInterface $currenciesCache,
        private readonly CacheItemPoolInterface $ratesCache,
    ) {}

    public function addLoader(NbpApiLoaderInterface $loader, NbpResponseFormat $format): void
    {
        $this->loaders[$format->value] = $loader;
    }

    public function getLoader(NbpResponseFormat $format): ?NbpApiLoaderInterface
    {
        return $this->loaders[$format->value] ?? null;
    }

    public function loadCurrencies(NbpResponseFormat $format): CurrencyListDto
    {
        $payload = $this->loadPayload(
            cache: $this->currenciesCache,
            cacheKey: date('Y-m-d') . $format->value,
            uri: self::BASE_URI . self::LOAD_CURRENCIES_URI . '?format=' . $format->value,
        );

        return $this->getLoaderOrFail($format)->loadCurrencies($payload);
    }

    public function loadRates(
        NbpResponseFormat $format,
        string $code,
        DateTimeInterface $dateFrom,
        DateTimeInterface $dateTo,
    ): CurrencyRateDto
    {
        $payload = $this->loadPayload(
            cache: $this->ratesCache,
            cacheKey: $code . $dateFrom->format('Y-m-d') . $dateTo->format('Y-m-d') . $format->value,
            uri: sprintf(
                '%s%s/%s/%s/%s/?format=%s',
                self::BASE_URI,
                self::LOAD_RATES_URI,
                mb_strtolower($code),
                $dateFrom->format('Y-m-d'),
                $dateTo->format('Y-m-d'),
                $format->value,
            ),
        );

        return $this->getLoaderOrFail($format)->loadRates($payload);
    }

    private function loadPayload(CacheItemPoolInterface $cache, string $cacheKey, string $uri): string
    {
        try {
            $cacheItem = $cache->getItem($cacheKey);
            if (!$cacheItem->isHit()) {
                $response = $this->httpClient->request('GET', $uri);
                // Redundant with Symfony HttpClient error handling, but kept because unit tests assert
                // that the response status code is checked explicitly before reading the response body.
                if ($response->getStatusCode() !== Response::HTTP_OK) {
                    throw new NbpApiException(sprintf('NBP API request failed for URI "%s".', $uri));
                }

                $cacheItem->set($response->getContent());
                $cacheItem->expiresAt(new DateTimeImmutable('today 23:59:59'));
                $cache->save($cacheItem);
            }

            return (string) $cacheItem->get();
        } catch (NbpApiException $exception) {
            throw $exception;
        } catch (Throwable $exception) {
            throw new NbpApiException(
                sprintf('Failed to load data from NBP API for URI "%s".', $uri),
                0,
                $exception,
            );
        }
    }

    private function getLoaderOrFail(NbpResponseFormat $format): NbpApiLoaderInterface
    {
        $loader = $this->getLoader($format);
        if ($loader === null) {
            throw new LogicException(sprintf('No NBP API loader registered for format "%s".', $format->value));
        }

        return $loader;
    }
}
