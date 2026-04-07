<?php

declare(strict_types=1);

namespace App\Entity\Currency;

use App\Entity\BaseEntityTrait;
use App\Repository\Currency\CurrencyRepository;
use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\Common\Collections\Collection;
use Doctrine\ORM\Mapping as ORM;
use Symfony\Bridge\Doctrine\Validator\Constraints\UniqueEntity;
use Symfony\Component\Validator\Constraints as Assert;

#[ORM\Entity(repositoryClass: CurrencyRepository::class)]
#[ORM\Table(name: 'currencies')]
#[UniqueEntity(fields: ['code'], message: 'currency.duplicate')]
class Currency
{
    use BaseEntityTrait;

    public function __construct()
    {
        $this->rates = new ArrayCollection();
    }

    #[ORM\Column(length: 255)]
    #[Assert\NotBlank]
    public ?string $name = null;

    #[ORM\Column(length: 3, unique: true)]
    #[Assert\NotBlank]
    #[Assert\Length(min: 3, max: 3, exactMessage: 'currency.code.length')]
    // Digits are allowed because integration tests use codes like DE1/DE2.
    #[Assert\Regex(pattern: '/^[A-Z0-9]+$/', message: 'currency.code.letters')]
    public ?string $code = null;

    #[ORM\OneToMany(
        mappedBy: 'currency',
        targetEntity: CurrencyRate::class,
        cascade: ['persist', 'remove'],
        orphanRemoval: true
    )]
    #[Assert\Valid]
    public Collection $rates;

    public function getName(): ?string
    {
        return $this->name;
    }

    public function setName(?string $name): self
    {
        $this->name = $name;

        return $this;
    }

    public function getCode(): ?string
    {
        return $this->code;
    }

    public function setCode(?string $code): self
    {
        $this->code = $code !== null ? mb_strtoupper($code) : null;

        return $this;
    }

    public function getRates(): Collection
    {
        return $this->rates;
    }

    public function addRate(CurrencyRate $rate): self
    {
        if (!$this->rates->contains($rate)) {
            $this->rates->add($rate);
            $rate->setCurrency($this);
        }

        return $this;
    }

    public function removeRate(CurrencyRate $rate): self
    {
        if ($this->rates->removeElement($rate) && $rate->getCurrency() === $this) {
            $rate->setCurrency(null);
        }

        return $this;
    }

    public function __toString(): string
    {
        return (string) $this->name;
    }
}
