<?php

declare(strict_types=1);

namespace App\Tests\Unit\Command;

use App\Command\CreateCurrencyCommand;
use App\Dto\CurrencyRateDto;
use App\Enum\NbpResponseFormat;
use App\Message\CreateCurrencyMessage;
use App\Service\Api\NbpApiInterface;
use PHPUnit\Framework\TestCase;
use Symfony\Component\Console\Application;
use Symfony\Component\Console\Tester\CommandTester;
use Symfony\Component\Messenger\Envelope;
use Symfony\Component\Messenger\MessageBusInterface;
use Symfony\Component\Validator\ConstraintViolation;
use Symfony\Component\Validator\ConstraintViolationList;
use Symfony\Component\Validator\Validator\ValidatorInterface;
use Symfony\Contracts\Translation\TranslatorInterface;

class CreateCurrencyCommandSpec extends TestCase
{
    private ?ValidatorInterface $validatorMock = null;
    private ?MessageBusInterface $messageBusMock = null;
    private ?CommandTester $commandTester = null;

    protected function setUp(): void
    {
        $translatorMock = $this->getMockBuilder(TranslatorInterface::class)
            ->disableOriginalConstructor()
            ->getMock();
        $this->validatorMock = $this->getMockBuilder(ValidatorInterface::class)
            ->disableOriginalConstructor()
            ->getMock();
        $this->messageBusMock = $this->getMockBuilder(MessageBusInterface::class)
            ->disableOriginalConstructor()
            ->getMock();
        $nbpApiMock = $this->getMockBuilder(NbpApiInterface::class)
            ->disableOriginalConstructor()
            ->getMock();

        $application = new Application();
        $application->add(new CreateCurrencyCommand(
            $translatorMock,
            $this->validatorMock,
            $this->messageBusMock,
            $nbpApiMock,
            NbpResponseFormat::JSON->value,
        ));
        $command = $application->find('app:currency:create');
        $this->commandTester = new CommandTester($command);
    }

    protected function tearDown(): void
    {
        $this->commandTester = null;
    }

    public function testShouldCreateCurrencyFromCli(): void
    {
        $this->validatorMock
            ->expects(self::once())
            ->method('validate')
            ->willReturn(new ConstraintViolationList([]));

        $this->messageBusMock
            ->expects(self::once())
            ->method('dispatch')
            ->with(self::isInstanceOf(CreateCurrencyMessage::class))
            ->willReturn(new Envelope(new CreateCurrencyMessage(
                new CurrencyRateDto('', '', '', [])
            )));

        $this->commandTester->execute(['code' => 'USD']);
        self::assertStringContainsString('[OK]', $this->commandTester->getDisplay());
    }

    public function testShouldFailToCreateCurrencyFromCliWhenCodeAlreadyExists(): void
    {
        $this->validatorMock
            ->expects(self::once())
            ->method('validate')
            ->willReturn(new ConstraintViolationList([
                new ConstraintViolation('error', '', [], null, '', null)
            ]));

        $this->commandTester->execute(['code' => 'USD']);
        self::assertStringContainsString('[ERROR]', $this->commandTester->getDisplay());
    }
}