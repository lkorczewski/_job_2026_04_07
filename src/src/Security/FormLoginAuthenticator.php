<?php

declare(strict_types=1);

namespace App\Security;

use App\Entity\Security\User;
use App\Enum\Route;
use App\Form\Security\LoginType;
use App\Model\Security\LoginModel;
use Symfony\Bundle\SecurityBundle\Security;
use Symfony\Component\Form\FormFactoryInterface;
use Symfony\Component\Form\FormInterface;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\RequestStack;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\HttpKernel\HttpKernelInterface;
use Symfony\Component\Routing\RouterInterface;
use Symfony\Component\Security\Core\Authentication\Token\TokenInterface;
use Symfony\Component\Security\Core\Authentication\Token\UsernamePasswordToken;
use Symfony\Component\Security\Core\Exception\AuthenticationException;
use Symfony\Component\Security\Core\User\PasswordUpgraderInterface;
use Symfony\Component\Security\Core\User\UserProviderInterface;
use Symfony\Component\Security\Http\Authenticator\AbstractLoginFormAuthenticator;
use Symfony\Component\Security\Http\Authenticator\Passport\Badge\PasswordUpgradeBadge;
use Symfony\Component\Security\Http\Authenticator\Passport\Badge\RememberMeBadge;
use Symfony\Component\Security\Http\Authenticator\Passport\Badge\UserBadge;
use Symfony\Component\Security\Http\Authenticator\Passport\Credentials\PasswordCredentials;
use Symfony\Component\Security\Http\Authenticator\Passport\Passport;
use Symfony\Component\Security\Http\HttpUtils;
use Symfony\Component\Security\Http\SecurityRequestAttributes;
use Symfony\Component\Security\Http\Util\TargetPathTrait;

class FormLoginAuthenticator extends AbstractLoginFormAuthenticator
{
    use TargetPathTrait;

    private FormInterface $form;

    public function __construct(
        private readonly HttpUtils             $httpUtils,
        private readonly HttpKernelInterface   $httpKernel,
        private readonly UserProviderInterface $userProvider,
        private readonly Security              $security,
        private readonly RequestStack          $requestStack,
        private readonly RouterInterface       $router,
        FormFactoryInterface                   $formFactory,
    )
    {
        $this->form = $formFactory->create(LoginType::class);
    }

    protected function getLoginUrl(Request $request): string
    {
        return $this->httpUtils->generateUri($request, Route::SECURITY_LOGIN->value);
    }

    public function supports(Request $request): bool
    {
        if (
            $request->attributes->get('_route') !== Route::SECURITY_LOGIN->value
            || !$request->isMethod('POST')
        ) {
            return false;
        }

        if (!$this->form->isSubmitted()) {
            $this->form->handleRequest($request);
            if ($lastUsername = $this->form->get('login')->getData()) {
                $request->getSession()->set(SecurityRequestAttributes::LAST_USERNAME, $lastUsername);
            }
        }

        if ($this->form->isValid()) {
            return true;
        }

        return false;
    }

    public function authenticate(Request $request): Passport
    {
        /** @var LoginModel $loginData */
        $loginData = $this->form->getData();

        $userBadge = new UserBadge($loginData->login, $this->userProvider->loadUserByIdentifier(...));
        $passport = new Passport($userBadge, new PasswordCredentials($loginData->password), [new RememberMeBadge()]);

        if ($this->userProvider instanceof PasswordUpgraderInterface) {
            $passport->addBadge(new PasswordUpgradeBadge($loginData->password, $this->userProvider));
        }

        return $passport;
    }

    public function createToken(Passport $passport, string $firewallName): TokenInterface
    {
        /** @var User $user */
        $user = $passport->getUser();

        return new UsernamePasswordToken($user, $firewallName, $user->getRoles());
    }

    public function onAuthenticationSuccess(Request $request, TokenInterface $token, string $firewallName): ?Response
    {
        $user = $token->getUser();

        if (!$user instanceof User) {
            return null;
        }

        return $this->httpUtils->createRedirectResponse($request, $this->router->generate(Route::CURRENCY_LIST->value));
    }

    public function start(Request $request, ?AuthenticationException $authException = null): Response
    {
        $firewallName = $this->security->getFirewallConfig($request)?->getName();
        $this->saveTargetPath($request->getSession(), $firewallName, $request->getUri());

        return parent::start($request, $authException);
    }
}