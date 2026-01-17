<?php


namespace App\Infrastructure\Doctrine\Repository;



use App\Domain\Entity\UserPermissions;
use App\Domain\Exception\EntityNotFoundException;
use App\Domain\Repository\UserPermissionsRepositoryInterface;
use App\Infrastructure\Doctrine\Filter\Filters;
use Doctrine\ORM\EntityManagerInterface;
use Doctrine\Persistence\ObjectRepository;

class UserPermissionsRepository implements UserPermissionsRepositoryInterface
{
    private ObjectRepository $repository;

    public function __construct(
        private EntityManagerInterface $em,
    )
    {
        $this->repository = $em->getRepository(UserPermissions::class);
    }

    public function getList(
        Filters $filters,
        int $offset,
        int $pageSize,
    ): array
    {
        $qb = $this->em->createQueryBuilder();

        $qb
            ->select(['DISTINCT up'])
            ->from(UserPermissions::class, 'up')
            ->andWhere($qb->expr()->eq('up.deleted', ':deleted'))
            ->setParameter('deleted', false)
            ->setMaxResults($pageSize)
            ->setFirstResult($offset);

        $filters->query($qb,'up');


        return $qb->getQuery()->getResult();
    }


    public function count(
        Filters $filters,
    ): int
    {
        $qb = $this->em->createQueryBuilder();

        $qb
            ->select(['count(DISTINCT up)'])
            ->from(UserPermissions::class, 'up')
            ->andWhere($qb->expr()->eq('up.deleted', ':deleted'))
            ->setParameter('deleted', false)
        ;

        $filters->query($qb, 'up');


        return $qb->getQuery()->getSingleScalarResult();
    }
}
