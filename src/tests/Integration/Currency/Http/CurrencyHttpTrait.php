<?php

declare(strict_types=1);

namespace App\Tests\Integration\Currency\Http;

use App\Entity\Currency\Currency;
use App\Tests\Utils\JsonSerializationTrait;
use Exception;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;

trait CurrencyHttpTrait
{
    use JsonSerializationTrait;

    /**
     * @throws Exception
     */
    public function requestCurrencyList(): Response
    {
        $client = $this->getTestingClient();
        $client->request(
            method: Request::METHOD_GET,
            uri: '/currencies',
        );
        return $client->getResponse();
    }

    /**
     * @throws Exception
     */
    public function requestCurrencyJsonList(): array
    {
        $client = $this->getTestingClient();
        $client->xmlHttpRequest(
            method: Request::METHOD_GET,
            uri: '/currencies/search',
        );
        return $this->toArray($client);
    }

    protected function requestCreateCurrency(Currency $currency): Response
    {
        $client = $this->getTestingClient();
        $crawler = $client->request(Request::METHOD_GET, '/currencies/new');

        $form = $crawler->selectButton('currency[save]')->form([
            'currency[name]' => $currency->getName(),
            'currency[code]' => $currency->getCode(),
        ]);

        $client->followRedirects(false);
        $client->submit($form);
        return $client->getResponse();
    }

    protected function requestUpdateCurrency(Currency $currency): Response
    {
        $client = $this->getTestingClient();
        $crawler = $client->request(Request::METHOD_GET, '/currencies/' . $currency->getId() . '/edit');

        $form = $crawler->selectButton('currency[save]')->form([
            'currency[name]' => $currency->getName(),
            'currency[code]' => $currency->getCode(),
        ]);

        $client->followRedirects(false);
        $client->submit($form);
        return $client->getResponse();
    }

    /**
     * @throws Exception
     */
    public function requestViewCurrency(Currency $currency): Response
    {
        $client = $this->getTestingClient();
        $client->request(
            method: Request::METHOD_GET,
            uri: '/currencies/' . $currency->getId() . '/view',
        );
        return $client->getResponse();
    }

    /**
     * @throws Exception
     */
    public function requestDeleteCurrency(Currency $currency): Response
    {
        $client = $this->getTestingClient();
        $client->request(
            method: Request::METHOD_GET,
            uri: '/currencies/' . $currency->getId() . '/delete',
        );
        return $client->getResponse();
    }
}