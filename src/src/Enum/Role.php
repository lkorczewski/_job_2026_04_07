<?php

declare(strict_types=1);

namespace App\Enum;

enum Role: string
{
    case ROLE_ADMIN = 'ROLE_ADMIN';
    case ROLE_USER = 'ROLE_USER';
    case PUBLIC_ACCESS = 'PUBLIC_ACCESS';
}
