<?php

namespace App\Application\CQRS\CommandHandler\Notification;

// use App\Application\CQRS\Command\Notification\UpdateAllAsRead;
// use App\Application\CQRS\CommandHandlerInterface;
// use App\Domain\Entity\Notification;
// use App\Domain\Repository\NotificationRepositoryInterface;
// use App\Infrastructure\Redis\RedisAdapter;
// use Redis;

class UpdateAllAsReadHandler implements CommandHandlerInterface
{

    // private Redis $redis;

    // public function __construct(
    //     private NotificationRepositoryInterface $notificationRepository,
    //     private RedisAdapter $redisAdapter,
    // )
    // {
    //     $this->redis = $this->redisAdapter->getPhpredisClient();
    // }

    // public function __invoke(UpdateAllAsRead $command)
    // {
    //     $this->notificationRepository->updateAllAsRead(
    //         $command->getCalledBy()->getUuid()
    //     );

    //     $this->redis->set(
    //         Notification::CACHE_PREFIX . $command->getCalledBy()->getUuid(),
    //         0
    //     );
    // }

}
