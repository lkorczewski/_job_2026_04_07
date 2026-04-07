<?php

declare(strict_types=1);

namespace App\Controller;

use App\Enum\Route as AppRoute;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

class DashboardController extends AbstractController
{
    #[Route(path: '/', name: AppRoute::DASHBOARD->value)]
    public function index(): Response
    {
        throw $this->createNotFoundException('Not implemented feature');
    }
}
