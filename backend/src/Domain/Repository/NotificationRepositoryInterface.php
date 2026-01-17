<?php

namespace App\Domain\Repository;

use App\Domain\Entity\Notification;
use App\Domain\Exception\EntityNotFoundException;
use App\Infrastructure\Doctrine\Filter\Filters;

interface NotificationRepositoryInterface
{
    /**
     * @param string $uuid
     * @return Notification
     * @throws EntityNotFoundException
     */
    public function find(string $uuid): Notification;

    public function getList(
        Filters $filters,
        string $userId,
        int $offset,
        int $pageSize,
    ): array;

    public function count(
        Filters $filters,
        string $userId,
    ): int;

    public function delete(Notification $notification): void;
    public function deleteAll(string $userId,): void;

    public function updateAllAsRead(string $userId): void;

    public function countNotRead(string $userId): int;

    public function deleteNewsletter(string $newsletterUuid): void;

}
