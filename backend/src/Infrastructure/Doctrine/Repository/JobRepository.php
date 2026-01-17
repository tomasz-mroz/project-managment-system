<?php

namespace App\Infrastructure\Doctrine\Repository;

use App\Domain\Entity\Job;
use App\Domain\Exception\EntityNotFoundException;
use App\Domain\Repository\JobRepositoryInterface;
use DateTime;
use Doctrine\ORM\EntityManagerInterface;
use Doctrine\Persistence\ObjectRepository;
use function Doctrine\ORM\QueryBuilder;

class JobRepository implements JobRepositoryInterface
{
    private ObjectRepository $repository;

    public function __construct(
        private EntityManagerInterface $em,
    )
    {
        $this->repository = $em->getRepository(Job::class);
    }

    public function find(string $uuid): Job
    {
        $job = $this->repository->find($uuid);

        if (!$job) {
            throw new EntityNotFoundException();
        }

        return $job;
    }

    public function findOlderThan(DateTime $date): array
    {
        $qb = $this->em->createQueryBuilder();

        $qb
            ->select('j')
            ->from(Job::class, 'j')
            ->andWhere($qb->expr()->andX(
                $qb->expr()->lte('j.requestedAt', ':requestedAt'),
                $qb->expr()->isNotNull('j.fileLocation')
            ))
            ->setParameter('requestedAt', $date)
        ;

        return $qb->getQuery()->getResult();
    }
}
