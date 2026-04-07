<?php

declare(strict_types=1);

namespace App\Security;

use Symfony\Component\HttpFoundation\Session\Storage\Handler\PdoSessionHandler;

class PostgresSessionHandler extends PdoSessionHandler
{
    public function __construct(string $dsn, array $options = [])
    {
        parent::__construct($dsn, [
            ...$options,
            'ttl' => 3600,
        ]);
    }
}