<?php

declare(strict_types=1);

namespace App\Controller\Security;

use App\Enum\Route as AppRoute;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\Security\Core\Exception\LogoutException;

class LogoutController extends AbstractController
{
    #[Route(path: '/logout', name: AppRoute::SECURITY_LOGOUT->value, methods: ['GET'])]
    public function __invoke(): never
    {
        throw new LogoutException('Code should never go here');
    }
}
