<?php

declare(strict_types=1);

namespace App\Service\Currency;

use App\Entity\Currency\Currency;

readonly class CurrencyImportFromNbpResult
{
    /**
     * @param string[] $messages
     */
    public function __construct(
        public bool $success,
        public ?Currency $currency = null,
        public array $messages = [],
    ) {}
}
