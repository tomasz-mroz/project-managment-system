<?php

// namespace App\Application\Controller\Notification;

// use App\Application\Common\ControllerHelper;
// use App\Application\Cqrs\Command\Notification\DeleteNotification;
// use App\Application\Response\AcceptedResponse;
// use App\Domain\Entity\Notification;
// use App\Domain\Repository\NotificationRepositoryInterface;
// use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
// use Symfony\Component\Messenger\MessageBusInterface;
// use Symfony\Component\Routing\Annotation\Route;

// #[Route(path: '/notification/all', methods: ['DELETE'])]
class DeleteNotificationAllController extends AbstractController
{

    // public function __construct(
    //     private NotificationRepositoryInterface $notificationRepository,
    //     private ControllerHelper        $controllerHelper,

    // )
    // {
    // }

    // public function __invoke()
    // {

    //     $this->notificationRepository->deleteAll($this->controllerHelper->getCurrentUserEntity()->getUuid());

    //     return new AcceptedResponse();
    // }
}