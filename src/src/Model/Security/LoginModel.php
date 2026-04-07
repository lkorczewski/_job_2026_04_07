<?php

declare(strict_types=1);

namespace App\Model\Security;

use Symfony\Component\Validator\Constraints as Assert;

class LoginModel
{
    #[Assert\NotBlank]
    public ?string $login = null;

    #[Assert\NotBlank]
    public ?string $password = null;
}