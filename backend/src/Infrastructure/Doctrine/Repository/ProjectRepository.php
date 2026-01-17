<?php


namespace App\Infrastructure\Doctrine\Repository;


// use App\Domain\Entity\Project;
// use App\Domain\Exception\EntityNotFoundException;
// use App\Domain\Repository\ProjectRepositoryInterface;
// use App\Infrastructure\Doctrine\Filter\Filters;
// use Doctrine\ORM\EntityManagerInterface;
// use Doctrine\ORM\QueryBuilder;
// use Doctrine\Persistence\ObjectRepository;

use App\Domain\Repository\ProjectRepositoryInterface;

class ProjectRepository implements ProjectRepositoryInterface
{
//     private ObjectRepository $repository;

//     public function __construct(
//         private EntityManagerInterface $em,
//     )
//     {
//         $this->repository = $em->getRepository(Project::class);
//     }

//     public function find(string $uuid): Project
//     {
//         $project = $this->repository->findOneBy([
//             'uuid' => $uuid,
//         ]);

//         if (!$project) {
//             throw new EntityNotFoundException();
//         }

//         return $project;
//     }

//     public function getList(
//         Filters $filters,
//         int     $offset,
//         int     $pageSize,
//     ): array
//     {
//         $qb = $this->em->createQueryBuilder();

//         $qb
//             ->select(['DISTINCT p'])
//             ->from(Project::class, 'p')
//             ->setMaxResults($pageSize)
//             ->setFirstResult($offset)
//             ->addOrderBy('p.createdAt', 'DESC');


//         $filters->query($qb, 'p');

//         return $qb->getQuery()->getResult();
//     }

//     public function count(
//         Filters $filters,
//     ): int
//     {
//         $qb = $this->em->createQueryBuilder();

//         $qb
//             ->select(['count(DISTINCT p)'])
//             ->from(Project::class, 'p');

//         $filters->query($qb, 'p');

//         return $qb->getQuery()->getSingleScalarResult();
//     }




}
