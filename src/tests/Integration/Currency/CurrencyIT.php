<?php

declare(strict_types=1);

namespace App\Tests\Integration\Currency;

use App\Entity\Currency\Currency;
use App\Entity\Currency\CurrencyRate;
use App\Tests\Integration\Currency\Http\CurrencyHttpTrait;
use App\Tests\Utils\AuthenticatedWebTestCase;
use DateTime;
use Doctrine\ORM\EntityManagerInterface;
use Exception;
use Symfony\Component\HttpFoundation\Response;

class CurrencyIT extends AuthenticatedWebTestCase
{
    use CurrencyHttpTrait;

    protected function getUserEmail(): string
    {
        return self::DEFAULT_ADMIN_EMAIL;
    }

    /**
     * @throws Exception
     */
    public function testShouldRenderListOfLocalCurrencies(): void
    {
        //when: User tries to enter currency list
        $response = $this->requestCurrencyList();
        $content = $response->getContent();

        //then: the response is successful
        self::assertResponseIsSuccessful();
        self::assertSelectorTextContains('h2.subtitle', 'Lista walut', $content);
        self::assertSelectorExists('a[href="/currencies/api/list"]');
        self::assertSelectorExists('a[href="/currencies/new"]');
        self::assertSelectorExists('script[src="/build/currency-list.js"]');
    }

    public function testShouldCreateNewCurrency(): void
    {
        //given: there are no currency records with given value in the database table
        $em = self::getContainer()->get('doctrine')->getManager();

        $currency = new Currency();
        $currency->setName('dev-1');
        $currency->setCode('DE1');

        //when: User tries to create new currency
        $response = $this->requestCreateCurrency($currency);

        //then: the response redirects user to currency list
        self::assertEquals(Response::HTTP_FOUND, $response->getStatusCode());

        //and: currency is saved to the database
        $dbCurrency = $em->getRepository(Currency::class)->findOneBy(['name' => 'dev-1']);
        self::assertNotNull($dbCurrency);
        self::assertInstanceOf(Currency::class, $dbCurrency);
        self::assertEquals('dev-1', $dbCurrency->getName());
        self::assertEquals('DE1', $dbCurrency->getCode());
    }

    public function testShouldUpdateExistingCurrency(): void
    {
        //given: there is an existing currency record in the database table
        $em = self::getContainer()->get('doctrine')->getManager();

        $currency = new Currency();
        $currency->setName('dev-1');
        $currency->setCode('DE1');

        $response = $this->requestCreateCurrency($currency);
        self::assertEquals(Response::HTTP_FOUND, $response->getStatusCode());

        $dbCurrency = $em->getRepository(Currency::class)->findOneBy(['name' => 'dev-1']);
        self::assertNotNull($dbCurrency);
        self::assertInstanceOf(Currency::class, $dbCurrency);
        self::assertEquals('dev-1', $dbCurrency->getName());
        self::assertEquals('DE1', $dbCurrency->getCode());

        //when: User tries to update currency values
        $dbCurrency->setName('dev-2');
        $dbCurrency->setCode('DE2');
        $response = $this->requestUpdateCurrency($dbCurrency);

        //then: the response redirects user to currency list
        self::assertEquals(Response::HTTP_FOUND, $response->getStatusCode());

        //and: updated currency values are saved to the database
        $em->refresh($dbCurrency);
        self::assertEquals('dev-2', $dbCurrency->getName());
        self::assertEquals('DE2', $dbCurrency->getCode());
    }

    /**
     * @throws Exception
     */
    public function testShouldViewExistingCurrency(): void
    {
        //given: there is an existing currency in the database table
        /** @var EntityManagerInterface $em */
        $em = self::getContainer()->get('doctrine')->getManager();

        $currency = new Currency();
        $currency->setName('dev-1');
        $currency->setCode('DE1');
        $response = $this->requestCreateCurrency($currency);
        self::assertEquals(Response::HTTP_FOUND, $response->getStatusCode());

        $dbCurrency = $em->getRepository(Currency::class)->findOneBy(['name' => 'dev-1']);

        $now = new DateTime();
        $currencyRate = new CurrencyRate();
        $currencyRate->setDate($now);
        $currencyRate->setValue(9.99);
        $dbCurrency->addRate($currencyRate);

        $em->flush();

        //when: User tries to view currency informations
        $response = $this->requestViewCurrency($dbCurrency);
        $content = $response->getContent();

        //then: the response is successful
        self::assertResponseIsSuccessful();
        self::assertSelectorTextContains('h2.subtitle', 'Podgląd waluty', $content);
        self::assertSelectorTextContains('h5.rates-list', 'Kurs na dzień', $content);
        self::assertInputValueSame('currency[name]', 'dev-1');
        self::assertInputValueSame('currency[code]', 'DE1');
        self::assertSelectorExists('a[href="/currencies"]');
        self::assertAnySelectorTextContains('li', $now->format('Y-m-d'), $content);
        self::assertAnySelectorTextContains('strong', '9.99 PLN', $content);
    }

    /**
     * @throws Exception
     */
    public function testShouldDeleteExistingCurrency(): void
    {
        //given: there is an existing currency in the database table
        /** @var EntityManagerInterface $em */
        $em = self::getContainer()->get('doctrine')->getManager();

        $currency = new Currency();
        $currency->setName('dev-1');
        $currency->setCode('DE1');
        $response = $this->requestCreateCurrency($currency);
        self::assertEquals(Response::HTTP_FOUND, $response->getStatusCode());

        $dbCurrency = $em->getRepository(Currency::class)->findOneBy(['name' => 'dev-1']);

        //when: User tries to delete that currency
        $response = $this->requestDeleteCurrency($dbCurrency);

        //then: the response redirects user to currency list
        self::assertEquals(Response::HTTP_FOUND, $response->getStatusCode());

        $dbCurrency = $em->getRepository(Currency::class)->findOneBy(['name' => 'dev-1']);
        self::assertNull($dbCurrency);
    }

    /**
     * @throws Exception
     */
    public function testShouldLoadJsonListOfCurrencies(): void
    {
        //given: there are Currency records in the database table
        $currency = new Currency();
        $currency->setName('dev-1');
        $currency->setCode('DE1');
        $response = $this->requestCreateCurrency($currency);
        self::assertEquals(Response::HTTP_FOUND, $response->getStatusCode());

        $currency = new Currency();
        $currency->setName('dev-2');
        $currency->setCode('DE2');
        $response = $this->requestCreateCurrency($currency);
        self::assertEquals(Response::HTTP_FOUND, $response->getStatusCode());

        //when: User tries to list all currencies as JSON
        $data = $this->requestCurrencyJsonList();

        //then: the response is successful
        self::assertResponseIsSuccessful();
        self::assertIsArray($data);
        self::assertArrayHasKey('data', $data);
        self::assertIsArray($data['data']);
        self::assertNotEmpty($data['data']);
        self::assertIsArray($data['data'][0]);
        self::assertArrayHasKey('id', $data['data'][0]);
        self::assertArrayHasKey('name', $data['data'][0]);
        self::assertArrayHasKey('code', $data['data'][0]);
        self::assertArrayHasKey('value', $data['data'][0]);
    }
}