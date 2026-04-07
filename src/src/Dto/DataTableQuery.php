<?php

declare(strict_types=1);

namespace App\Dto;

readonly class DataTableQuery
{
    public function __construct(
        public string $search,
        public string $orderColumn,
        public string $orderDirection,
        public int $start,
        public int $length,
        public int $draw,
    ) {}
}
