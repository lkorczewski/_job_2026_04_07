<?php

declare(strict_types=1);

namespace App\Tests\Unit\Api;

use App\Dto\CurrencyListDto;
use App\Dto\CurrencyRateDto;
use App\Enum\NbpResponseFormat;
use App\Exception\Nbp\NbpApiException;
use App\Service\Api\Loader\NbpApiLoaderInterface;
use App\Service\Api\NbpApi;
use DateTime;
use Psr\Cache\CacheItemInterface;
use Psr\Cache\CacheItemPoolInterface;
use Psr\Cache\InvalidArgumentException;
use Symfony\Bundle\FrameworkBundle\Test\KernelTestCase;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Contracts\HttpClient\Exception\ClientExceptionInterface;
use Symfony\Contracts\HttpClient\Exception\RedirectionExceptionInterface;
use Symfony\Contracts\HttpClient\Exception\ServerExceptionInterface;
use Symfony\Contracts\HttpClient\Exception\TransportExceptionInterface;
use Symfony\Contracts\HttpClient\HttpClientInterface;
use Symfony\Contracts\HttpClient\ResponseInterface;

class ApiSpec extends KernelTestCase
{
    /**
     * @throws TransportExceptionInterface
     * @throws NbpApiException
     * @throws InvalidArgumentException
     * @throws ServerExceptionInterface
     * @throws RedirectionExceptionInterface
     * @throws ClientExceptionInterface
     */
    public function testShouldMakeApiCallForNbpCurrenciesIfThereIsNoCachedData(): void
    {
        //given: there are empty caches
        $cacheKey = date('Y-m-d').NbpResponseFormat::JSON->value;

        $cacheItemMock = $this->getMockBuilder(CacheItemInterface::class)
            ->disableOriginalConstructor()
            ->getMock();

        $cacheItemMock
            ->expects(self::once())
            ->method('isHit')
            ->willReturn(false);

        $cacheItemMock
            ->expects(self::once())
            ->method('expiresAt')
            ->withAnyParameters();

        $cacheItemMock
            ->expects(self::once())
            ->method('set')
            ->withAnyParameters();

        $cacheItemMock
            ->expects(self::once())
            ->method('get')
            ->withAnyParameters()
            ->willReturn('{}');

        $cacheItemPoolMock = $this->getMockBuilder(CacheItemPoolInterface::class)
            ->disableOriginalConstructor()
            ->getMock();

        $cacheItemPoolMock
            ->expects(self::once())
            ->method('getItem')
            ->with($cacheKey)
            ->willReturn($cacheItemMock);

        $cacheItemPoolMock
            ->expects(self::once())
            ->method('save')
            ->withAnyParameters();

        $responseMock = $this->getMockBuilder(ResponseInterface::class)
            ->disableOriginalConstructor()
            ->getMock();

        $responseMock
            ->expects(self::once())
            ->method('getStatusCode')
            ->willReturn(Response::HTTP_OK);

        $httpClientMock = $this->getMockBuilder(HttpClientInterface::class)
            ->disableOriginalConstructor()
            ->getMock();

        $httpClientMock
            ->expects(self::once())
            ->method('request')
            ->withAnyParameters()
            ->willReturn($responseMock);

        $loaderMock = $this->getMockBuilder(NbpApiLoaderInterface::class)
            ->disableOriginalConstructor()
            ->getMock();

        $loaderMock
            ->expects(self::once())
            ->method('loadCurrencies')
            ->withAnyParameters()
            ->willReturn(new CurrencyListDto('', '', '', []));

        $nbpApi = new NbpApi($httpClientMock, $cacheItemPoolMock, $cacheItemPoolMock);
        $nbpApi->addLoader($loaderMock,NbpResponseFormat::JSON);

        //when: User tries to load nbp currencies
        $nbpApi->loadCurrencies(NbpResponseFormat::JSON);

        //then: cache item is being created and saved
    }

    /**
     * @throws TransportExceptionInterface
     * @throws NbpApiException
     * @throws InvalidArgumentException
     * @throws ServerExceptionInterface
     * @throws RedirectionExceptionInterface
     * @throws ClientExceptionInterface
     */
    public function testShouldNotMakeApiCallForNbpCurrenciesIfThereIsCachedDataAvailable(): void
    {
        //given: there are empty caches
        $cacheKey = date('Y-m-d').NbpResponseFormat::JSON->value;

        $cacheItemMock = $this->getMockBuilder(CacheItemInterface::class)
            ->disableOriginalConstructor()
            ->getMock();

        $cacheItemMock
            ->expects(self::once())
            ->method('isHit')
            ->willReturn(true);

        $cacheItemMock
            ->expects(self::never())
            ->method('expiresAt')
            ->withAnyParameters();

        $cacheItemMock
            ->expects(self::never())
            ->method('set')
            ->withAnyParameters();

        $cacheItemMock
            ->expects(self::once())
            ->method('get')
            ->withAnyParameters()
            ->willReturn('{}');

        $cacheItemPoolMock = $this->getMockBuilder(CacheItemPoolInterface::class)
            ->disableOriginalConstructor()
            ->getMock();

        $cacheItemPoolMock
            ->expects(self::once())
            ->method('getItem')
            ->with($cacheKey)
            ->willReturn($cacheItemMock);

        $cacheItemPoolMock
            ->expects(self::never())
            ->method('save')
            ->withAnyParameters();

        $responseMock = $this->getMockBuilder(ResponseInterface::class)
            ->disableOriginalConstructor()
            ->getMock();

        $responseMock
            ->expects(self::never())
            ->method('getStatusCode');

        $httpClientMock = $this->getMockBuilder(HttpClientInterface::class)
            ->disableOriginalConstructor()
            ->getMock();

        $httpClientMock
            ->expects(self::never())
            ->method('request')
            ->withAnyParameters();

        $loaderMock = $this->getMockBuilder(NbpApiLoaderInterface::class)
            ->disableOriginalConstructor()
            ->getMock();

        $loaderMock
            ->expects(self::once())
            ->method('loadCurrencies')
            ->withAnyParameters()
            ->willReturn(new CurrencyListDto('', '', '', []));

        $nbpApi = new NbpApi($httpClientMock, $cacheItemPoolMock, $cacheItemPoolMock);
        $nbpApi->addLoader($loaderMock,NbpResponseFormat::JSON);

        //when: User tries to load nbp currencies
        $nbpApi->loadCurrencies(NbpResponseFormat::JSON);

        //then: cache item is being loaded and served
    }

    /**
     * @throws TransportExceptionInterface
     * @throws NbpApiException
     * @throws InvalidArgumentException
     * @throws ServerExceptionInterface
     * @throws RedirectionExceptionInterface
     * @throws ClientExceptionInterface
     */
    public function testShouldMakeApiCallForNbpCurrencyRatesIfThereIsNoCachedData(): void
    {
        //given: there are empty caches
        $code = 'USD';
        $dateFrom = new DateTime('2025-01-01');
        $dateTo = new DateTime('2025-01-31');
        $cacheKey = $code.$dateFrom->format('Y-m-d').$dateTo->format('Y-m-d').NbpResponseFormat::JSON->value;

        $cacheItemMock = $this->getMockBuilder(CacheItemInterface::class)
            ->disableOriginalConstructor()
            ->getMock();

        $cacheItemMock
            ->expects(self::once())
            ->method('isHit')
            ->willReturn(false);

        $cacheItemMock
            ->expects(self::once())
            ->method('expiresAt')
            ->withAnyParameters();

        $cacheItemMock
            ->expects(self::once())
            ->method('set')
            ->withAnyParameters();

        $cacheItemMock
            ->expects(self::once())
            ->method('get')
            ->withAnyParameters()
            ->willReturn('{}');

        $cacheItemPoolMock = $this->getMockBuilder(CacheItemPoolInterface::class)
            ->disableOriginalConstructor()
            ->getMock();

        $cacheItemPoolMock
            ->expects(self::once())
            ->method('getItem')
            ->with($cacheKey)
            ->willReturn($cacheItemMock);

        $cacheItemPoolMock
            ->expects(self::once())
            ->method('save')
            ->withAnyParameters();

        $responseMock = $this->getMockBuilder(ResponseInterface::class)
            ->disableOriginalConstructor()
            ->getMock();

        $responseMock
            ->expects(self::once())
            ->method('getStatusCode')
            ->willReturn(Response::HTTP_OK);

        $httpClientMock = $this->getMockBuilder(HttpClientInterface::class)
            ->disableOriginalConstructor()
            ->getMock();

        $httpClientMock
            ->expects(self::once())
            ->method('request')
            ->withAnyParameters()
            ->willReturn($responseMock);

        $loaderMock = $this->getMockBuilder(NbpApiLoaderInterface::class)
            ->disableOriginalConstructor()
            ->getMock();

        $loaderMock
            ->expects(self::once())
            ->method('loadRates')
            ->withAnyParameters()
            ->willReturn(new CurrencyRateDto('', '', '', []));

        $nbpApi = new NbpApi($httpClientMock, $cacheItemPoolMock, $cacheItemPoolMock);
        $nbpApi->addLoader($loaderMock,NbpResponseFormat::JSON);

        //when: User tries to load nbp currencies
        $nbpApi->loadRates(NbpResponseFormat::JSON, $code, $dateFrom, $dateTo);

        //then: cache item is being created and saved
    }

    /**
     * @throws TransportExceptionInterface
     * @throws NbpApiException
     * @throws InvalidArgumentException
     * @throws ServerExceptionInterface
     * @throws RedirectionExceptionInterface
     * @throws ClientExceptionInterface
     */
    public function testShouldNotMakeApiCallForNbpCurrencyRatesIfThereIsCachedDataAvailable(): void
    {
        //given: there are empty caches
        $code = 'USD';
        $dateFrom = new DateTime('2025-01-01');
        $dateTo = new DateTime('2025-01-31');
        $cacheKey = $code.$dateFrom->format('Y-m-d').$dateTo->format('Y-m-d').NbpResponseFormat::JSON->value;

        $cacheItemMock = $this->getMockBuilder(CacheItemInterface::class)
            ->disableOriginalConstructor()
            ->getMock();

        $cacheItemMock
            ->expects(self::once())
            ->method('isHit')
            ->willReturn(true);

        $cacheItemMock
            ->expects(self::never())
            ->method('expiresAt')
            ->withAnyParameters();

        $cacheItemMock
            ->expects(self::never())
            ->method('set')
            ->withAnyParameters();

        $cacheItemMock
            ->expects(self::once())
            ->method('get')
            ->withAnyParameters()
            ->willReturn('{}');

        $cacheItemPoolMock = $this->getMockBuilder(CacheItemPoolInterface::class)
            ->disableOriginalConstructor()
            ->getMock();

        $cacheItemPoolMock
            ->expects(self::once())
            ->method('getItem')
            ->with($cacheKey)
            ->willReturn($cacheItemMock);

        $cacheItemPoolMock
            ->expects(self::never())
            ->method('save')
            ->withAnyParameters();

        $responseMock = $this->getMockBuilder(ResponseInterface::class)
            ->disableOriginalConstructor()
            ->getMock();

        $responseMock
            ->expects(self::never())
            ->method('getStatusCode');

        $httpClientMock = $this->getMockBuilder(HttpClientInterface::class)
            ->disableOriginalConstructor()
            ->getMock();

        $httpClientMock
            ->expects(self::never())
            ->method('request')
            ->withAnyParameters();

        $loaderMock = $this->getMockBuilder(NbpApiLoaderInterface::class)
            ->disableOriginalConstructor()
            ->getMock();

        $loaderMock
            ->expects(self::once())
            ->method('loadRates')
            ->withAnyParameters()
            ->willReturn(new CurrencyRateDto('', '', '', []));

        $nbpApi = new NbpApi($httpClientMock, $cacheItemPoolMock, $cacheItemPoolMock);
        $nbpApi->addLoader($loaderMock,NbpResponseFormat::JSON);

        //when: User tries to load nbp currency rates
        $nbpApi->loadRates(NbpResponseFormat::JSON, $code, $dateFrom, $dateTo);

        //then: cache item is being loaded and served
    }
}
