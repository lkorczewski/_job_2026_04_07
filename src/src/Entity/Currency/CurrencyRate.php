<?php

declare(strict_types=1);

namespace App\Entity\Currency;

use App\Entity\BaseEntityTrait;
use DateTimeInterface;
use Doctrine\DBAL\Types\Types;
use Doctrine\ORM\Mapping as ORM;
use Symfony\Bridge\Doctrine\Validator\Constraints\UniqueEntity;
use Symfony\Component\Validator\Constraints as Assert;

#[ORM\Entity]
#[ORM\Table(name: 'currency_rates')]
#[UniqueEntity(fields: ['currency', 'date'], message: 'currency.rate.duplicate')]
class CurrencyRate
{
    use BaseEntityTrait;

    #[ORM\Column(type: Types::DATE_MUTABLE)]
    #[Assert\NotNull]
    #[Assert\Type(type: DateTimeInterface::class)]
    #[Assert\LessThanOrEqual('today')]
    public ?DateTimeInterface $date = null;

    #[ORM\Column(type: Types::FLOAT)]
    #[Assert\NotNull]
    #[Assert\GreaterThan(0)]
    public ?float $value = null;

    #[ORM\ManyToOne(targetEntity: Currency::class, inversedBy: 'rates')]
    #[ORM\JoinColumn(nullable: false, onDelete: 'CASCADE')]
    #[Assert\NotNull]
    public ?Currency $currency = null;

    public function getDate(): ?DateTimeInterface
    {
        return $this->date;
    }

    public function setDate(?DateTimeInterface $date): self
    {
        $this->date = $date;

        return $this;
    }

    public function getValue(): ?float
    {
        return $this->value;
    }

    public function setValue(?float $value): self
    {
        $this->value = $value;

        return $this;
    }

    public function getCurrency(): ?Currency
    {
        return $this->currency;
    }

    public function setCurrency(?Currency $currency): self
    {
        $this->currency = $currency;

        return $this;
    }

    public function __toString(): string
    {
        return (string) $this->value;
    }
}
