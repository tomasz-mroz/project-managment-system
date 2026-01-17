<?php


namespace App\Infrastructure\Doctrine\Repository;



// use App\Domain\Entity\LoginLog;
// use App\Domain\Entity\User;
// use App\Domain\Repository\LoginLogRepositoryInterface;
// use App\Infrastructure\Doctrine\Filter\Filters;
// use Doctrine\ORM\EntityManagerInterface;
// use Doctrine\Persistence\ObjectRepository;

class LoginLogRepository
//    implements LoginLogRepositoryInterface
{

//     public function __construct(
//         private EntityManagerInterface $em,
//     )
//     {
//         $this->repository = $em->getRepository(LoginLog::class);
//     }

//     public function create(
//         User $user,
//     ): void
//     {
//         $log = new LoginLog();

//         $log->setUser($user);

//         $this->em->persist($log);
//         $this->em->flush();
//     }

//     public function getList(
//         Filters $filters,
//         int $offset,
//         int $pageSize,
//     ): array
//     {
//         $qb = $this->em->createQueryBuilder();

//         $qb
//             ->select(['DISTINCT ll'])
//             ->from(LoginLog::class, 'll')
//             ->addOrderBy('ll.id', 'DESC')
//             ->setMaxResults($pageSize)
//             ->setFirstResult($offset);

//         $filters->query($qb,'ll');


//         return $qb->getQuery()->getResult();
//     }

//     public function count(
//         Filters $filters,
//     ): int
//     {
//         $qb = $this->em->createQueryBuilder();

//         $qb
//             ->select(['count(DISTINCT ll)'])
//             ->from(LoginLog::class, 'll')
//         ;

//         $filters->query($qb, 'll');


//         return $qb->getQuery()->getSingleScalarResult();
//     }

}
