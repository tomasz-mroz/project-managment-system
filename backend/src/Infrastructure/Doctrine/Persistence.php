<?php


namespace App\Infrastructure\Doctrine;


use App\Domain\PersistenceInterface;
use Doctrine\ORM\EntityManagerInterface;
use Doctrine\Persistence\ManagerRegistry;

class Persistence implements PersistenceInterface
{

    public function __construct(
        private EntityManagerInterface $em,
        private ManagerRegistry $managerRegistry,
    )
    {
    }

    public function persist($object): void
    {
        $this->em->persist($object);
    }

    public function flush(): void
    {
        $this->em->flush();
    }

    public function remove($object): void
    {
        $this->em->remove($object);
    }

    public function clear()
    {
        $this->em->clear();
    }

    public function refresh($object): void
    {
        $this->em->refresh($object);
    }

    public function resetManager(): void
    {
        $this->managerRegistry->resetManager();
    }

    public function beginTransaction(): void
    {
        $this->em->beginTransaction();
    }

    public function commit(): void
    {
        $this->em->commit();
    }

    public function rollback(): void
    {
        $this->em->rollback();
    }

    public function contains(mixed $object): bool
    {
        return $this->em->contains($object);
    }

    public function detach(...$objects): void
    {
        foreach ($objects as $object) {
            $this->em->detach($object);
        }
    }

    public function getReference(string $class, mixed $id): object
    {
        return $this->em->getReference($class, $id);
    }

    public function isOpen(): bool
    {
        return $this->em->isOpen();
    }
}
