<?php

namespace App\Domain\Repository;

use App\Domain\Entity\Task;
use App\Domain\Exception\EntityNotFoundException;
use App\Infrastructure\Doctrine\Filter\Filters;

interface TaskRepositoryInterface
{
    /**
     * @param string $uuid
     * @return Task
     * @throws EntityNotFoundException
     */
    public function find(string $uuid): Task;

    public function getList(
        Filters $filters,
        int $offset,
        int $pageSize,
        ?string $userId,
        ?array $userPermissions,
        ?string $sortBy = 'createdAt',
        ?string $sortOrder = 'null',
    ): array;

    public function count(
        Filters $filters,
        ?string $userId,
        ?array $userPermissions,
    ): int;
}