<?php

declare(strict_types=1);

namespace App\Enum;

enum NbpResponseFormat: string
{
    case JSON = 'json';
    case XML = 'xml';
}