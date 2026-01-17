<?php


namespace App\Domain\Repository;



use App\Domain\Exception\EntityNotFoundException;
use App\Infrastructure\Doctrine\Filter\Filters;

interface UserPermissionsRepositoryInterface
{
    /**
     * @param Filters $filters
     * @param int $offset
     * @param int $pageSize
     * @return array
     */
    public function getList(
        Filters $filters,
        int $offset,
        int $pageSize
    ): array;

    /**
     * @param Filters $filters
     * @return int
     */
    public function count(
        Filters $filters,
    ): int;
}
