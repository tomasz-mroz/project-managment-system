<?php

namespace App\Repository;

use App\Domain\Entity\Users;
use App\Domain\Repository\UserRepositoryInterface;
use App\Domain\Exception\EntityNotFoundException;
use App\Infrastructure\Doctrine\Filter\Filters;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;
use Symfony\Component\Security\Core\Exception\UnsupportedUserException;
use Symfony\Component\Security\Core\User\PasswordAuthenticatedUserInterface;
use Symfony\Component\Security\Core\User\PasswordUpgraderInterface;

/**
 * @extends ServiceEntityRepository<Users>
 */
class UsersRepository extends ServiceEntityRepository implements PasswordUpgraderInterface, UserRepositoryInterface
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, Users::class);
    }

    /**
     * Used to upgrade (rehash) the user's password automatically over time.
     */
    public function upgradePassword(PasswordAuthenticatedUserInterface $user, string $newHashedPassword): void
    {
        if (!$user instanceof Users) {
            throw new UnsupportedUserException(sprintf('Instances of "%s" are not supported.', $user::class));
        }

        $user->setPassword($newHashedPassword);
        $this->getEntityManager()->persist($user);
        $this->getEntityManager()->flush();
    }

    public function get(string $uuid): Users
    {
        $user = parent::find($uuid); // Używamy metody find() z EntityRepository
        if (!$user) {
            throw new EntityNotFoundException(sprintf('User with UUID %s not found', $uuid));
        }
        return $user;
    }

    public function findByUsername(string $username): Users
    {
        $user = $this->findOneBy(['username' => $username]);
        if (!$user) {
            throw new EntityNotFoundException(sprintf('User with username %s not found', $username));
        }
        return $user;
    }

    public function findByEmail(string $email): Users
    {
        $user = $this->findOneBy(['email' => $email]);
        if (!$user) {
            throw new EntityNotFoundException(sprintf('User with email %s not found', $email));
        }
        return $user;
    }

    public function getList(Filters $filters, int $offset, int $pageSize): array
    {
        // Prosta implementacja - możesz rozbudować
        $qb = $this->createQueryBuilder('u');

        // Tutaj dodaj logikę filtrów
        // $filters->apply($qb);

        return $qb
            ->setFirstResult($offset)
            ->setMaxResults($pageSize)
            ->getQuery()
            ->getResult();
    }

}
