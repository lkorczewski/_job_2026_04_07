<?php

declare(strict_types=1);

namespace App\Tests\Utils;

use App\Entity\Security\User;
use App\Repository\Security\UserRepository;
use Doctrine\ORM\NonUniqueResultException;
use Exception;
use RuntimeException;
use Symfony\Bundle\FrameworkBundle\KernelBrowser;
use Symfony\Bundle\FrameworkBundle\Test\WebTestCase;
use Symfony\Component\HttpFoundation\Session\SessionFactoryInterface;
use Symfony\Component\HttpFoundation\Session\SessionInterface;

abstract class AuthenticatedWebTestCase extends WebTestCase
{
    public const string DEFAULT_ADMIN_EMAIL = 'user-admin@example.com';

    public const string DEFAULT_USER_EMAIL = 'user-default@example.com';

    private ?KernelBrowser $client = null;
    private ?User $loggedInUser = null;

    /**
     * @before
     * @throws Exception
     */
    public function setupClient(): void
    {
        if ($this->client === null) {
            self::ensureKernelShutdown();
            $this->client = static::createClient();
        }
        $this->loginUser($this->getUserEmail());
    }

    public function getTestingClient(): KernelBrowser
    {
        if ($this->client === null) {
            throw new RuntimeException('Invalid Client');
        }
        return $this->client;
    }

    public function getLoggedInUser(): User
    {
        if ($this->loggedInUser === null) {
            throw new RuntimeException('No User');
        }
        return $this->loggedInUser;
    }

    protected abstract function getUserEmail(): string;

    /**
     * @throws NonUniqueResultException
     */
    protected function loginUser(string $email): void
    {
        $entityManager = $this->client->getKernel()->getContainer()->get('doctrine')->getManager();
        /** @var UserRepository $userRepository */
        $userRepository = $entityManager->getRepository(User::class);
        $this->loggedInUser = $userRepository->loadUserByIdentifier($email);
        $this->client->loginUser($this->loggedInUser);
    }

    protected function ensureSessionOnCurrentRequest(KernelBrowser $client): void
    {
        if ($client->getRequest()->hasSession()) {
            return;
        }

        /** @var SessionFactoryInterface $sessionFactory */
        $sessionFactory = self::getContainer()->get('session.factory');
        /** @var SessionInterface $session */
        $session = $sessionFactory->createSession();
        $sessionCookie = $client->getCookieJar()->get($session->getName());

        if ($sessionCookie !== null) {
            $session->setId($sessionCookie->getValue());
        }

        $session->start();
        $client->getRequest()->setSession($session);
    }
}
