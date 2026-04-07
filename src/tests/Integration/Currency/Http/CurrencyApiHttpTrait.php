<?php

declare(strict_types=1);

namespace App\Tests\Integration\Currency\Http;

use App\Tests\Utils\JsonSerializationTrait;
use Exception;
use Symfony\Bundle\FrameworkBundle\KernelBrowser;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use function Symfony\Component\String\s;

trait CurrencyApiHttpTrait
{
    use JsonSerializationTrait;

    /**
     * @throws Exception
     */
    public function requestNbpCurrencyList(): Response
    {
        $client = $this->getTestingClient();
        $client->request(
            method: Request::METHOD_GET,
            uri: '/currencies/api/list',
        );
        return $client->getResponse();
    }

    /**
     * @throws Exception
     */
    public function requestNbpCurrencyJsonList(): array
    {
        $client = $this->getTestingClient();
        $client->xmlHttpRequest(
            method: Request::METHOD_GET,
            uri: '/currencies/api/search',
        );
        return $this->toArray($client);
    }

    /**
     * @throws Exception
     */
    public function requestNbpCurrencyAdd(string $code): KernelBrowser
    {
        $client = $this->getTestingClient();
        $client->request(
            method: Request::METHOD_GET,
            uri: '/currencies/api/add/' . s($code)->upper(),
        );

        $this->ensureSessionOnCurrentRequest($client);

        return $client;
    }

    /**
     * @throws Exception
     */
    public function accessRouteByNonAdminUser(string $route, array $params = [], bool $isAjaxRequest = false): void
    {
        $client = $this->getTestingClient();

        if($isAjaxRequest) {
            $client->xmlHttpRequest(
                method: Request::METHOD_GET,
                uri: $route,
                parameters: $params,
            );
        }else {
            $client->request(
                method: Request::METHOD_GET,
                uri: $route,
                parameters: $params,
            );
        }
    }

}
