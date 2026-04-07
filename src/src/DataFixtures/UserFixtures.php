<?php

declare(strict_types=1);

namespace App\DataFixtures;

use App\Entity\Security\User;
use Doctrine\Bundle\FixturesBundle\Fixture;
use Doctrine\Persistence\ObjectManager;
use Generator;
use Symfony\Component\PasswordHasher\Hasher\UserPasswordHasherInterface;
use Symfony\Component\PropertyAccess\PropertyAccess;

class UserFixtures extends Fixture
{
    public function __construct(
        private readonly UserPasswordHasherInterface $passwordHasher,
    ) {}

    public function load(ObjectManager $manager): void
    {
        $propertyAccessor = PropertyAccess::createPropertyAccessor();

        $userModel = new User();
        foreach (self::getUsersData() as $userData) {
            $user = clone $userModel;
            foreach ($userData as $property => $value) {
                $propertyAccessor->setValue($user, $property, $value);
            }
            $user->setPassword($this->passwordHasher->hashPassword($user, $userData['login']));
            $manager->persist($user);
            $manager->flush();
        }
    }

    public static function getUsersData(): Generator
    {
        yield [
            'login' => 'admin',
            'name' => 'User',
            'lastName' => 'Admin',
            'email' => 'user-admin@example.com',
            'roles' => ['ROLE_ADMIN'],
        ];
        yield [
            'login' => 'user',
            'name' => 'User',
            'lastName' => 'Default',
            'email' => 'user-default@example.com',
            'roles' => ['ROLE_USER'],
        ];
    }
}
