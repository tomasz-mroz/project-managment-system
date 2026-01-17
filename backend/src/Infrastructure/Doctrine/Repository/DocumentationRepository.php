<?php

namespace App\Infrastructure\Doctrine\Repository;

use App\Application\Security\Security;
use App\Domain\Entity\Documentation;
use App\Domain\Exception\EntityNotFoundException;
use App\Domain\Repository\DocumentationRepositoryInterface;
use App\Infrastructure\Doctrine\Filter\Filters;
use Doctrine\ORM\EntityManagerInterface;
use Doctrine\ORM\QueryBuilder;
use Doctrine\Persistence\ObjectRepository;

class DocumentationRepository implements DocumentationRepositoryInterface
{
    private ObjectRepository $repository;

    public function __construct(
        private EntityManagerInterface $em,
    ) {
        $this->repository = $em->getRepository(Documentation::class);
    }

    public function findAll(): array
    {
        return $this->repository->findBy([]);
    }

    public function find(string $uuid): Documentation
    {
        $documentation = $this->repository->findOneBy([
            'uuid' => $uuid
        ]);

        if (!$documentation) {
            throw new EntityNotFoundException();
        }

        return $documentation;
    }

    public function getList(
        Filters $filters,
        int $offset,
        int $pageSize,
        ?string $userId,
        ?array $userPermissions,
        ?string $sortBy = 'createdAt',
        ?string $sortOrder = 'DESC',
    ): array {
        $qb = $this->em->createQueryBuilder();

        $qb
            ->select('DISTINCT d')
            ->from(Documentation::class, 'd')
            ->setFirstResult($offset)
            ->setMaxResults($pageSize);

        $this->filterUsername($qb, $filters->getValue('username'));
        $filters->query($qb, 'd');
        $this->filterAccess($qb, $userRegionalId, $userId, $userPermissions);

        if ($sortBy) {
            $qb->orderBy('d.' . $sortBy, $sortOrder ?: 'null');
        }

        return $qb->getQuery()->getResult();
    }

    public function count(
        Filters $filters,
        ?string $userId,
        ?array $userPermissions,
    ): int {
        $qb = $this->em->createQueryBuilder();

        $qb
            ->select('COUNT(DISTINCT d.uuid)')
            ->from(Documentation::class, 'd')
            ->leftJoin('d.createdBy', 'c');

        $this->filterUsername($qb, $filters->getValue('username'));
        $filters->query($qb, 'd');
        $this->filterAccess($qb, $userId, $userPermissions);

        return (int) $qb->getQuery()->getSingleScalarResult();
    }

    private function filterUsername(QueryBuilder $qb, ?string $username): void
    {
        if (!$username) {
            return;
        }

        $qb
            ->join('d.createdBy', 'user')
            ->andWhere(
                $qb->expr()->orX(
                    $qb->expr()->like('user.firstName', ':username'),
                    $qb->expr()->like('user.lastName', ':username'),
                    $qb->expr()->like(
                        $qb->expr()->concat(
                            $qb->expr()->concat('user.firstName', $qb->expr()->literal(' ')),
                            'user.lastName'
                        ),
                        ':username'
                    )
                )
            )
            ->setParameter('username', '%' . $username . '%');
    }

    private function filterAccess(QueryBuilder $qb, ?string $regionalId, ?string $userId, ?array $userPermissions): void
    {
        if (
            is_array($userPermissions) &&
            isset($userPermissions[Security::DOCUMENTATION]) &&
            $userPermissions[Security::MODULE_DOCUMENTATION] === Security::ADMIN_ROOT
            ) {
            return;
        }


        if ( is_array($userPermissions) &&
            isset($userPermissions[Security::MODULE_DOCUMENTATION]) &&
            $userPermissions[Security::MODULE_DOCUMENTATION] === Security::LIMITED_READ
           ) {
            $qb
                ->andWhere($qb->expr()->orX(
                    $qb->expr()->eq('d.createdBy', ':userId')
                ))
                ->setParameter('userId', $userId);
        }
    }
}