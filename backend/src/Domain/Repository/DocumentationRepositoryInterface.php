<?php

namespace App\Domain\Repository;

use App\Domain\Entity\Documentation;
use App\Domain\Exception\EntityNotFoundException;
use App\Infrastructure\Doctrine\Filter\Filters;

interface DocumentationRepositoryInterface
{
    /**
     * @param string $uuid
     * @return Documentation
     * @throws EntityNotFoundException
     */
    public function find(string $uuid): Documentation;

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