<?php


namespace App\Infrastructure\Doctrine\Repository;


use App\Domain\Entity\Dictionary;
use App\Domain\Exception\EntityNotFoundException;
use App\Domain\Repository\DictionaryRepositoryInterface;
use Doctrine\ORM\EntityManagerInterface;
use Doctrine\Persistence\ObjectRepository;
use Exception;

class DictionaryRepository implements DictionaryRepositoryInterface
{

    private ObjectRepository $repository;

    public function __construct(
        private EntityManagerInterface $em,
    )
    {
        $this->repository = $em->getRepository(Dictionary::class);
    }

    public function find(int $id): Dictionary
    {
        $dict = $this->repository->findOneBy([
            'id' => $id,
        ]);

        if (!$dict) {
            throw new EntityNotFoundException();
        }

        return $dict;
    }

    public function findOne(string $type, string $key): Dictionary
    {
        $dict = $this->repository->findOneBy([
            'type' => $type,
            'key' => $key,
        ]);

        if (!$dict) {
            throw new EntityNotFoundException();
        }

        return $dict;
    }

    public function findMultiple(string $type, array $keys): array
    {
        $qb = $this->repository->createQueryBuilder('d');

        $qb
            ->andWhere($qb->expr()->andX(
                $qb->expr()->eq('d.type', ':type'),
                $qb->expr()->in('d.key', ':keys')
            ))
            ->setParameters([
                'type' => $type,
                'keys' => $keys,
            ])
        ;

        return $qb->getQuery()->getResult();
    }

    public function findAll(): array
    {
        return $this->repository->findBy([
            'deleted' => false,
        ]);
    }

    public function findByName(string $name, ?string $type = null): Dictionary
    {
        if (null === $type) {
            $dict = $this->repository->findOneBy([
                'name' => $name,
            ]);
        } else {
            $dict = $this->repository->findOneBy([
                'name' => $name,
                'type' => $type,
            ]);
        }

        if (!$dict) {
            throw new EntityNotFoundException();
        }

        return $dict;
    }

    public function setAllAsDeleted(): void
    {
        $qb = $this->em->createQueryBuilder();

        $qb
            ->update(Dictionary::class, 'd')
            ->set('d.deleted', ':deleted')
            ->setParameter('deleted', true);

        $qb->getQuery()->execute();
    }

    public function getList(): array
    {
        $qb = $this->em->createQueryBuilder();

        $qb
            ->select(['DISTINCT d'])
            ->from(Dictionary::class, 'd')
            ->orderBy('d.id', 'DESC')
        ;

        return $qb->getQuery()->getResult();
    }
}
