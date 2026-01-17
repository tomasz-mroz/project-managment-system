<?php

namespace App\Infrastructure\Doctrine\Repository;

use App\Domain\Entity\Notification;
use App\Domain\Exception\EntityNotFoundException;
use App\Domain\Repository\NotificationRepositoryInterface;
use App\Infrastructure\Doctrine\Filter\Filters;
use Doctrine\ORM\EntityManagerInterface;
use Doctrine\Persistence\ObjectRepository;

class NotificationRepository implements NotificationRepositoryInterface
{
    private ObjectRepository $repository;

    public function __construct(
        private EntityManagerInterface $em,
    )
    {
        $this->repository = $em->getRepository(Notification::class);
    }

    public function find(string $uuid): Notification
    {
        $notification = $this->repository->findOneBy([
            'uuid' => $uuid,
        ]);

        if (!$notification) {
            throw new EntityNotFoundException();
        }

        return $notification;
    }

    public function getList(Filters $filters, string $userId, int $offset, int $pageSize,): array
    {
        $qb = $this->em->createQueryBuilder();

        $qb
            ->select(['DISTINCT n'])
            ->from(Notification::class, 'n')
            ->setMaxResults($pageSize)
            ->andWhere($qb->expr()->eq('n.user', ':user'))
            ->setParameter('user', $userId)
            ->setFirstResult($offset)
            ->addOrderBy('n.createdAt', 'DESC')
        ;

        $filters->query($qb,'n');

        return $qb->getQuery()->getResult();
    }

    public function count(Filters $filters, string $userId,): int
    {
        $qb = $this->em->createQueryBuilder();

        $qb
            ->select(['count(DISTINCT n)'])
            ->andWhere($qb->expr()->eq('n.user', ':user'))
            ->setParameter('user', $userId)
            ->from(Notification::class, 'n')
        ;

        $filters->query($qb, 'n');

        return $qb->getQuery()->getSingleScalarResult();
    }

    public function updateAllAsRead(string $userId): void
    {
        $qb = $this->em->createQueryBuilder();

        $qb
            ->update(Notification::class, 'n')
            ->set('n.read', ':read')
            ->andWhere($qb->expr()->andX(
                $qb->expr()->eq('n.user', ':user')
            ))
            ->setParameter('read', true)
            ->setParameter('user', $userId)
        ;

        $qb->getQuery()->execute();
    }

    public function countNotRead(string $userId): int
    {
        $qb = $this->em->createQueryBuilder();

        $qb
            ->select(['count(DISTINCT n)'])
            ->andWhere($qb->expr()->andX(
                $qb->expr()->eq('n.user', ':user'),
                $qb->expr()->eq('n.read', ':read')
            ))
            ->setParameter('user', $userId)
            ->setParameter('read', false)
            ->from(Notification::class, 'n')
        ;

        return $qb->getQuery()->getSingleScalarResult();
    }

    public function delete(Notification $notification): void
    {
        $qb = $this->em->createQueryBuilder();

        $qb
            ->delete(Notification::class, 'n')
            ->andWhere($qb->expr()->eq('n.uuid', ':uuid'))
            ->setParameter('uuid', $notification->getUuid())
        ;

        $qb->getQuery()->execute();
    }

    public function deleteAll(string $userId): void
    {
        $qb = $this->em->createQueryBuilder();

        $qb
            ->delete(Notification::class, 'n')
            ->andWhere($qb->expr()->eq('n.user', ':user'))
            ->setParameter('user', $userId)
        ;

        $qb->getQuery()->execute();
    }
}
