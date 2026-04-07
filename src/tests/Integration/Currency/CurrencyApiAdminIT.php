<?php

declare(strict_types=1);

namespace App\Tests\Integration\Currency;

use App\Entity\Currency\Currency;
use App\Tests\Integration\Currency\Http\CurrencyApiHttpTrait;
use App\Tests\Utils\AuthenticatedWebTestCase;
use Doctrine\ORM\EntityManagerInterface;
use Exception;

class CurrencyApiAdminIT extends AuthenticatedWebTestCase
{
    use CurrencyApiHttpTrait;

    protected function getUserEmail(): string
    {
        return self::DEFAULT_ADMIN_EMAIL;
    }

    /**
     * @throws Exception
     */
    public function testShouldRenderListOfNbpCurrencies(): void
    {
        //when: User tries to enter currency list
        $response = $this->requestNbpCurrencyList();
        $content = $response->getContent();

        //then: the response is successful
        self::assertResponseIsSuccessful();
        self::assertSelectorTextContains('h2.subtitle', 'Waluty dostępne w API NBP', $content);
        self::assertSelectorExists('a[href="/currencies"]');
        self::assertSelectorExists('script[src="/build/currency-api-list.js"]');
    }

    /**
     * @throws Exception
     */
    public function testShouldLoadJsonListOfNbpCurrencies(): void
    {
        //when: User tries to enter currency list
        $data = $this->requestNbpCurrencyJsonList();

        //then: the response is successful
        self::assertResponseIsSuccessful();
        self::assertIsArray($data);
        self::assertArrayHasKey('data', $data);
        self::assertIsArray($data['data']);
        self::assertNotEmpty($data['data']);
        self::assertIsArray($data['data'][0]);
        self::assertArrayHasKey('currency', $data['data'][0]);
        self::assertArrayHasKey('code', $data['data'][0]);
        self::assertArrayHasKey('mid', $data['data'][0]);
    }

    /**
     * @throws Exception
     */
    public function testShouldAddUsdCurrencyFromNbpData(): void
    {
        //when: User tries to enter add currency from NBP API
        $this->requestNbpCurrencyAdd('USD');

        //then: the response redirects user to currency list
        self::assertResponseRedirects('/currencies');

        //and: currency is saved to the database
        $em = self::getContainer()->get('doctrine')->getManager();
        $dbCurrency = $em->getRepository(Currency::class)->findOneBy(['code' => 'USD']);
        self::assertNotNull($dbCurrency);
        self::assertInstanceOf(Currency::class, $dbCurrency);
        self::assertEquals('USD', $dbCurrency->getCode());
    }

    /**
     * @throws Exception
     */
    public function testShouldFailWhenAddingNonExistingCurrencyFromNbpData(): void
    {
        //when: User tries to enter add currency from NBP API
        $browser = $this->requestNbpCurrencyAdd('XXX');

        $flashes = $browser->getRequest()->getSession()->getFlashBag()->all();
        
        //then: user is given flash warning message
        self::assertArrayHasKey('warning', $flashes);
        self::assertNotEmpty($flashes['warning']);
        self::assertStringContainsString('Błąd pobierania danych z API NBP', $flashes['warning'][0]);

        //and: the response redirects user to API currency list
        self::assertResponseRedirects('/currencies/api/list');
    }

    /**
     * @throws Exception
     */
    public function testShouldFailWhenAddingDuplicateCurrencyFromNbpData(): void
    {
        //given: there are Users in the database table and currency already exists
        $currency = new Currency();
        $currency->setCode('USD');
        $currency->setName('dolar amerykański');

        /** @var EntityManagerInterface $em */
        $em = self::$kernel->getContainer()->get('doctrine')->getManager();
        $em->persist($currency);
        $em->flush();

        //when: User tries to enter add currency from NBP API multiple times
        $browser = $this->requestNbpCurrencyAdd('USD');

        $flashes = $browser->getRequest()->getSession()->getFlashBag()->all();

        //then: user is given flash warning message
        self::assertArrayHasKey('warning', $flashes);
        self::assertNotEmpty($flashes['warning']);
        self::assertStringContainsString('Waluta o tym kodzie już istnieje', $flashes['warning'][0]);

        //and: the response redirects user to API currency list
        self::assertResponseRedirects('/currencies/api/list');
    }
}
