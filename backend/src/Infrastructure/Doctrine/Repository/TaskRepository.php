<?php

namespace App\Infrastructure\Doctrine\Repository;

use App\Application\Security\Security;
use App\Domain\Entity\Task;
use App\Domain\Exception\EntityNotFoundException;
use App\Domain\Repository\TaskRepositoryInterface;
use App\Infrastructure\Doctrine\Filter\Filters;
use Doctrine\ORM\EntityManagerInterface;
use Doctrine\ORM\QueryBuilder;
use Doctrine\Persistence\ObjectRepository;

class TaskRepository implements TaskRepositoryInterface
{
    private ObjectRepository $repository;

    public function __construct(
        private EntityManagerInterface $em,
    ) {
        $this->repository = $em->getRepository(Task::class);
    }

    public function findAll(): array
    {
        return $this->repository->findBy([]);
    }

    public function find(string $uuid): Task
    {
        $task = $this->repository->findOneBy([
            'uuid' => $uuid
        ]);

        if (!$task) {
            throw new EntityNotFoundException();
        }

        return $task;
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
            ->select('DISTINCT t')
            ->from(Task::class, 't')
            ->setFirstResult($offset)
            ->setMaxResults($pageSize);

        $this->filterUsername($qb, $filters->getValue('username'));
        $filters->query($qb, 't');
        $this->filterAccess($qb, $userRegionalId, $userId, $userPermissions);

        if ($sortBy) {
            $qb->orderBy('t.' . $sortBy, $sortOrder ?: 'null');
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
            ->select('COUNT(DISTINCT t.uuid)')
            ->from(Task::class, 't')
            ->leftJoin('t.createdBy', 'c');

        $this->filterUsername($qb, $filters->getValue('username'));
        $filters->query($qb, 't');
        $this->filterAccess($qb, $userId, $userPermissions);

        return (int) $qb->getQuery()->getSingleScalarResult();
    }

    private function filterUsername(QueryBuilder $qb, ?string $username): void
    {
        if (!$username) {
            return;
        }

        $qb
            ->join('t.createdBy', 'user')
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
            isset($userPermissions[Security::TASK]) &&
            $userPermissions[Security::MODULE_TASK] === Security::ADMIN_ROOT
            ) {
            return;
        }


        if ( is_array($userPermissions) &&
            isset($userPermissions[Security::MODULE_TASK]) &&
            $userPermissions[Security::MODULE_TASK] === Security::LIMITED_READ
           ) {
            $qb
                ->andWhere($qb->expr()->orX(
                    $qb->expr()->eq('t.createdBy', ':userId')
                ))
                ->setParameter('userId', $userId);
        }
    }
}