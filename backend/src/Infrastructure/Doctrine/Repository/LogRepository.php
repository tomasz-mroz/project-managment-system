<?php


namespace App\Infrastructure\Doctrine\Repository;


use App\Domain\Entity\CommissionImportRow;
use App\Domain\Entity\Dictionary;
use App\Domain\Entity\Log;
use App\Domain\Entity\LogToday;
use App\Domain\Entity\User;
use App\Domain\Repository\LogRepositoryInterface;
use App\Infrastructure\Doctrine\Filter\Filters;
use Doctrine\ORM\EntityManagerInterface;
use Doctrine\ORM\QueryBuilder;
use Doctrine\Persistence\ObjectRepository;

class LogRepository implements LogRepositoryInterface
{
    private ObjectRepository $repository;

    public function __construct(
        private EntityManagerInterface $em,
        private EntityManagerInterface $emToday,
    )
    {
        $this->repository = $em->getRepository(Log::class);
        $this->repositoryToday = $emToday->getRepository(LogToday::class);
    }

    public function create(
        string $entity,
        string $entityId,
        array $previous,
        array $changes,
        ?User $user = null,
        ?string $note = null,
    ): void
    {
        $log = new LogToday();

        $log->setEntity($entity);
        $log->setEntityId($entityId);
        $log->setPrevious($previous);
        $log->setChanges($changes);
        $log->setUser($user);
        $log->setNote($note);

        $this->emToday->persist($log);
        $this->emToday->flush();
    }

    public function getList(
        int $offset,
        int $pageSize,
        string $entity,
        string $entityId
    ): array
    {
        $qbToday = $this->repositoryToday->createQueryBuilder('lt');
        $qbToday->where('lt.entity = :entity')
            ->andWhere('lt.entityId = :entityId')
            ->setParameters(['entity' => $entity, 'entityId' => $entityId])
            ->orderBy('lt.createdAt', 'DESC')
            ->setMaxResults($pageSize)
            ->setFirstResult($offset);

        $logsToday = $qbToday->getQuery()->getResult();

        $qbLog = $this->repository->createQueryBuilder('l');
        $qbLog->where('l.entity = :entity')
            ->andWhere('l.entityId = :entityId')
            ->setParameters(['entity' => $entity, 'entityId' => $entityId])
            ->orderBy('l.createdAt', 'DESC')
            ->setMaxResults($pageSize)
            ->setFirstResult($offset);

        $logs = $qbLog->getQuery()->getResult();

        $combinedLogs = array_merge($logs, $logsToday);

        usort($combinedLogs, function($a, $b) {
            return $b->getCreatedAt() <=> $a->getCreatedAt(); // Zakładając, że masz metodę getCreatedAt() w encji
        });

        return $combinedLogs;
    }


    public function count(string $entity, string $entityId): int
    {
        $qbToday = $this->repositoryToday->createQueryBuilder('lt');
        $qbToday->where('lt.entity = :entity')
            ->andWhere('lt.entityId = :entityId')
            ->setParameters(['entity' => $entity, 'entityId' => $entityId]);


        $logsToday = $qbToday->getQuery()->getResult();

        $qbLog = $this->repository->createQueryBuilder('l');
        $qbLog->where('l.entity = :entity')
            ->andWhere('l.entityId = :entityId')
            ->setParameters(['entity' => $entity, 'entityId' => $entityId]);

        $logs = $qbLog->getQuery()->getResult();

        $combinedLogs = array_merge($logs, $logsToday);


        return count($combinedLogs);
    }


    public function sendLogTodayToLog(
    ): void
    {

        $query = $this->em->getConnection()->prepare('
          INSERT INTO log (user_id, entity, entity_id, created_at, changes, previous,note)
            SELECT  user_id, entity, entity_id, created_at, changes, previous,note
            FROM log_today
        ');

        $query->execute();
    }
    public function deleteLogToday(): void
    {
        $qb = $this->em->createQueryBuilder();

        $query = $qb->getEntityManager()->getConnection()->prepare('
          DELETE  FROM crm.log_today
        ');

        $query->execute();
    }


}
