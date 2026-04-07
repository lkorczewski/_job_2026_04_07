<?php

declare(strict_types=1);

namespace App\Repository\Security;

use App\Entity\Security\User;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\ORM\NonUniqueResultException;
use Doctrine\Persistence\ManagerRegistry;
use Symfony\Bridge\Doctrine\Security\User\UserLoaderInterface;
use Symfony\Component\Security\Core\User\UserInterface;

class UserRepository extends ServiceEntityRepository implements UserLoaderInterface
{
    public function __construct(
        ManagerRegistry $registry,
    )
    {
        parent::__construct($registry, User::class);
    }

    /**
     * @throws NonUniqueResultException
     */
    public function loadUserByIdentifier(string $identifier): ?UserInterface
    {
        $qb = $this->createQueryBuilder('u');
        $orX = $qb->expr()->orX();
        $orX->add($qb->expr()->eq('LOWER(u.email)', ':email'));
        $orX->add($qb->expr()->eq('u.login', ':identifier'));
        $qb->setParameter('email', mb_strtolower($identifier));
        $qb->setParameter('identifier', $identifier);
        $qb->where($orX);
        return $qb->getQuery()->getOneOrNullResult();
    }
}
