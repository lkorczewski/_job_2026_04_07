<?php

declare(strict_types=1);

namespace App\MessageHandler;

use App\Entity\Currency\Currency;
use App\Entity\Currency\CurrencyRate;
use App\Message\CreateCurrencyMessage;
use DateTime;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Component\Messenger\Attribute\AsMessageHandler;

#[AsMessageHandler]
class CreateCurrencyHandler
{
    public function __construct(
        private readonly EntityManagerInterface $entityManager,
    ) {}

    public function __invoke(CreateCurrencyMessage $message): void
    {
        $currencyRate = $message->currencyRate;

        $currency = new Currency()
            ->setCode($currencyRate->code)
            ->setName($currencyRate->currency);

        foreach ($currencyRate->rates as $date => $value) {
            $currency->addRate(
                new CurrencyRate()
                    ->setDate(new DateTime($date))
                    ->setValue($value),
            );
        }

        $this->entityManager->persist($currency);
        $this->entityManager->flush();
    }
}
