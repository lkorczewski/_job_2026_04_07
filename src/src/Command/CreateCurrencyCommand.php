<?php

declare(strict_types=1);

namespace App\Command;

use App\Dto\CurrencyRateDto;
use App\Entity\Currency\Currency;
use App\Entity\Currency\CurrencyRate;
use App\Enum\NbpResponseFormat;
use App\Message\CreateCurrencyMessage;
use App\Service\Api\NbpApiInterface;
use DateTime;
use DateTimeImmutable;
use Symfony\Component\Console\Attribute\AsCommand;
use Symfony\Component\Console\Command\Command;
use Symfony\Component\Console\Input\InputArgument;
use Symfony\Component\Console\Input\InputInterface;
use Symfony\Component\Console\Output\OutputInterface;
use Symfony\Component\Console\Style\SymfonyStyle;
use Symfony\Component\Messenger\MessageBusInterface;
use Symfony\Component\Validator\Validator\ValidatorInterface;
use Symfony\Contracts\Translation\TranslatorInterface;
use Throwable;

#[AsCommand(name: 'app:currency:create')]
class CreateCurrencyCommand extends Command
{
    public function __construct(
        private readonly TranslatorInterface $translator,
        private readonly ValidatorInterface $validator,
        private readonly MessageBusInterface $messageBus,
        private readonly NbpApiInterface $nbpApi,
        private readonly string $nbpApiFormat,
    ) {
        parent::__construct();
    }

    protected function configure(): void
    {
        $this->addArgument('code', InputArgument::REQUIRED, 'Currency code');
    }

    protected function execute(InputInterface $input, OutputInterface $output): int
    {
        $io = new SymfonyStyle($input, $output);
        $code = mb_strtoupper(trim((string) $input->getArgument('code')));
        $dateTo = new DateTimeImmutable('today');
        $dateFrom = $dateTo->modify('-29 days');

        try {
            $currencyRate = $this->nbpApi->loadRates(
                NbpResponseFormat::from($this->nbpApiFormat),
                $code,
                $dateFrom,
                $dateTo,
            ) ?: new CurrencyRateDto('','','',[]);
        } catch (Throwable) {
            $io->error($this->translator->trans('currency.message.fetch_error'));

            return Command::FAILURE;
        }

        $currency = $this->createCurrency($currencyRate);
        $violations = $this->validator->validate($currency);

        if (count($violations) > 0) {
            foreach ($violations as $violation) {
                $io->error($violation->getMessage());
            }

            return Command::FAILURE;
        }

        $this->messageBus->dispatch(new CreateCurrencyMessage($currencyRate));
        $io->success($this->translator->trans('currency.message.created'));

        return Command::SUCCESS;
    }

    private function createCurrency(CurrencyRateDto $currencyRate): Currency
    {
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

        return $currency;
    }
}
