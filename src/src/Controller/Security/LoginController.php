<?php

declare(strict_types=1);

namespace App\Controller\Security;

use App\Entity\Security\User;
use App\Enum\Route as AppRoute;
use App\Form\Security\LoginType;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\Security\Http\Authentication\AuthenticationUtils;

class LoginController extends AbstractController
{
    #[Route(path: '/login', name: AppRoute::SECURITY_LOGIN->value)]
    public function __invoke(
        Request             $request,
        AuthenticationUtils $authenticationUtils,
    ): Response
    {
        if ($this->getUser() instanceof User) {
            return $this->redirectToRoute(AppRoute::CURRENCY_LIST->value);
        }
        $form = $this->createForm(LoginType::class);
        $form->get('login')->setData($authenticationUtils->getLastUsername());

        $form->handleRequest($request);

        return $this->render('views/security/login.html.twig', [
            'form' => $form->createView(),
            'error' => $authenticationUtils->getLastAuthenticationError(),
        ]);
    }
}
