<?php

declare(strict_types=1);

namespace App\Tests\Unit\Entity;

use App\Entity\Currency\Currency;
use App\Entity\Currency\CurrencyRate;
use DateTime;
use Symfony\Bundle\FrameworkBundle\Test\KernelTestCase;

class CurrencySpec extends KernelTestCase
{
    public function testShouldCheckIfCurrencyEntityHasAllRequiredMethods(): void
    {
        //given: there is object of class Currency
        $dateTime = new DateTime('2025-01-01');
        $currency = new Currency();
        $currencyRate = new CurrencyRate();
        $currencyRate->setValue(9.99);
        $currencyRate->setDate($dateTime);

        //then: it should implement getter/setter/adder/remover methods for all properties
        $currency->setName('test');
        self::assertSame('test' , $currency->getName());

        $currency->setCode('USD');
        self::assertSame('USD' , $currency->getCode());

        $currency->addRate($currencyRate);
        self::assertNotEmpty($currency->getRates());

        /** @var CurrencyRate $firstCurrencyRate */
        $firstCurrencyRate = $currency->getRates()->first();
        self::assertNotFalse($firstCurrencyRate);
        self::assertSame(9.99, $firstCurrencyRate->getValue());
        self::assertSame($dateTime, $firstCurrencyRate->getDate());

        $currency->removeRate($currencyRate);
        self::assertEmpty($currency->getRates());

        self::assertSame('test', (string) $currency);
        self::assertSame('9.99', (string) $currencyRate);
    }
}
