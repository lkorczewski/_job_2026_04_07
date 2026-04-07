<?php

declare(strict_types=1);

namespace App\Tests\Integration\Currency;

use App\Tests\Integration\Currency\Http\CurrencyApiHttpTrait;
use App\Tests\Utils\AuthenticatedWebTestCase;
use Exception;
use Symfony\Component\HttpFoundation\Response;

class CurrencyApiUserIT extends AuthenticatedWebTestCase
{
    use CurrencyApiHttpTrait;

    protected function getUserEmail(): string
    {
        return self::DEFAULT_USER_EMAIL;
    }

    /**
     * @throws Exception
     * @dataProvider loadApiEndpoints
     */
    public function testShouldReturnUnauthorizedForNonAdminUser(string $path, array $params, bool $isAjaxRequest): void
    {
        //given: there are Users in the database table

        //when: User tries to access NBP API routes
        $this->accessRouteByNonAdminUser($path, $params, $isAjaxRequest);

        //then: the response is 403 Forbidden
        self::assertResponseStatusCodeSame(Response::HTTP_FORBIDDEN);
    }

    public static function loadApiEndpoints(): array
    {
        return [
            '/currencies/api/list' => ['/currencies/api/list', [], false],
            '/currencies/api/search' => ['/currencies/api/search', [], true],
            '/currencies/api/add/USD' => ['/currencies/api/add/USD', [], false],
        ];
    }

}