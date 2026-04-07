<?php

declare(strict_types=1);

namespace App\Service\Currency;

use App\Entity\Currency\Currency;
use App\Entity\Currency\CurrencyRate;
use App\Enum\NbpResponseFormat;
use App\Message\CreateCurrencyMessage;
use App\Service\Api\NbpApiInterface;
use DateTime;
use DateTimeImmutable;
use Symfony\Component\Messenger\MessageBusInterface;
use Symfony\Component\Validator\Validator\ValidatorInterface;
use Symfony\Contracts\Translation\TranslatorInterface;
use Throwable;

class CurrencyImportFromNbpService
{
    public function __construct(
        private readonly NbpApiInterface $nbpApi,
        private readonly MessageBusInterface $messageBus,
        private readonly ValidatorInterface $validator,
        private readonly TranslatorInterface $translator,
        private readonly string $nbpApiFormat,
    ) {}

    public function import(string $code): CurrencyImportFromNbpResult
    {
        $code = mb_strtoupper(trim($code));
        $dateTo = new DateTimeImmutable('today');
        $dateFrom = $dateTo->modify('-29 days');

        try {
            $apiCurrency = $this->nbpApi->loadRates(
                NbpResponseFormat::from($this->nbpApiFormat),
                $code,
                $dateFrom,
                $dateTo,
            );
        } catch (Throwable) {
            return new CurrencyImportFromNbpResult(
                success: false,
                messages: [$this->translator->trans('currency.message.fetch_error')],
            );
        }

        $currency = new Currency()
            ->setCode($apiCurrency->code)
            ->setName($apiCurrency->currency);

        foreach ($apiCurrency->rates as $date => $value) {
            $currency->addRate(
                new CurrencyRate()
                    ->setDate(new DateTime($date))
                    ->setValue($value),
            );
        }

        $violations = $this->validator->validate($currency);
        if (count($violations) > 0) {
            $messages = [];

            foreach ($violations as $violation) {
                $messages[] = $violation->getMessage();
            }

            return new CurrencyImportFromNbpResult(
                success: false,
                messages: $messages,
            );
        }

        $this->messageBus->dispatch(new CreateCurrencyMessage($apiCurrency));

        return new CurrencyImportFromNbpResult(
            success: true,
            currency: $currency,
        );
    }
}
