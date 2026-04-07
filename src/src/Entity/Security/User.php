<?php

declare(strict_types=1);

namespace App\Entity\Security;

use App\Entity\BaseEntityTrait;
use App\Enum\Role as RoleEnum;
use App\Repository\Security\UserRepository;
use Doctrine\ORM\Mapping as ORM;
use Symfony\Component\Security\Core\User\EquatableInterface;
use Symfony\Component\Security\Core\User\PasswordAuthenticatedUserInterface;
use Symfony\Component\Security\Core\User\UserInterface;
use Symfony\Component\Validator\Constraints as Assert;

#[ORM\Entity(repositoryClass: UserRepository::class)]
#[ORM\Table(name: 'users')]
class User implements UserInterface, PasswordAuthenticatedUserInterface, EquatableInterface
{
    use BaseEntityTrait;

    private const string LETTER_REGEX_PATTERN = '/[\p{Latin}0-9]+/i';

    #[ORM\Column(length: 320)]
    #[Assert\Email]
    #[Assert\NotBlank]
    public ?string $email = null;

    #[ORM\Column(nullable: true)]
    public ?string $password = null;

    #[ORM\Column(length: 200)]
    #[Assert\NotBlank]
    #[Assert\NoSuspiciousCharacters]
    #[Assert\Regex([
        'pattern' => self::LETTER_REGEX_PATTERN,
        'message' => 'user.field.must_contain.letters',
    ])]
    private ?string $login = null;

    #[ORM\Column(length: 200)]
    #[Assert\NotBlank]
    #[Assert\NoSuspiciousCharacters]
    #[Assert\Regex([
        'pattern' => self::LETTER_REGEX_PATTERN,
        'message' => 'user.field.must_contain.letters',
    ])]
    public ?string $name = null;

    #[ORM\Column(length: 200)]
    #[Assert\NotBlank]
    #[Assert\NoSuspiciousCharacters]
    #[Assert\Regex([
        'pattern' => self::LETTER_REGEX_PATTERN,
        'message' => 'user.field.must_contain.letters',
    ])]
    public ?string $lastName = null;

    #[ORM\Column]
    public array $roles = [];

    public function __toString(): string
    {
        return $this->name . ' ' . $this->lastName;
    }

    public function isEqualTo(UserInterface $user): bool
    {
        if (!$user instanceof User) {
            return false;
        }

        if (
            $this->getId() !== $user->getId()
            || $this->getLogin() !== $user->getLogin()
        ) {
            return false;
        }

        return true;
    }

    /**
     * A visual identifier that represents this user.
     *
     * @see UserInterface
     */
    public function getUserIdentifier(): string
    {
        return (string)$this->email;
    }

    /**
     * @see UserInterface
     */
    public function eraseCredentials(): void
    {
    }

    public function getEmail(): ?string
    {
        return $this->email;
    }

    public function setEmail(?string $email): void
    {
        $this->email = $email;
    }

    public function getPassword(): ?string
    {
        return $this->password;
    }

    public function setPassword(?string $password): void
    {
        $this->password = $password;
    }

    public function getLogin(): ?string
    {
        return $this->login;
    }

    public function setLogin(?string $login): void
    {
        $this->login = $login;
    }

    public function getName(): ?string
    {
        return $this->name;
    }

    public function setName(?string $name): void
    {
        $this->name = $name;
    }

    public function getLastName(): ?string
    {
        return $this->lastName;
    }

    public function setLastName(?string $lastName): void
    {
        $this->lastName = $lastName;
    }

    public function getRoles(): array
    {
        $roles = $this->roles;
        $roles[] = RoleEnum::ROLE_USER->value;
        return array_unique($roles);
    }

    public function setRoles(array $roles): void
    {
        $this->roles = array_unique($roles);
    }

}
