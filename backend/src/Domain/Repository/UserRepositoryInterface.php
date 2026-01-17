<?php


namespace App\Domain\Repository;


use App\Domain\Entity\Users;
use App\Domain\Exception\EntityNotFoundException;
use App\Infrastructure\Doctrine\Filter\Filters;

interface UserRepositoryInterface
{

    /**
     * @param string $uuid
     * @return Users
     * @throws EntityNotFoundException
     */
    public function get(string $uuid): Users;

    /**
     * @param string $username
     * @return Users
     * @throws EntityNotFoundException
     */
    public function findByUsername(string $username): Users;

    /**
     * @param string $email
     * @return Users
     * @throws EntityNotFoundException
     */
    public function findByEmail(string $email): Users;

    public function getList(
        Filters $filters,
        int $offset,
        int $pageSize
    ): array;
}
