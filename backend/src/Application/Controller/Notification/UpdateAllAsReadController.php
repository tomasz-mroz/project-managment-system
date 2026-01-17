<?php

namespace App\Application\Controller\Notification;

// use App\Application\Common\ControllerHelper;
// use App\Application\Cqrs\Command\Notification\UpdateAllAsRead;
// use App\Application\Response\AcceptedResponse;
// use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
// use Symfony\Component\Messenger\MessageBusInterface;
// use Symfony\Component\Routing\Annotation\Route;

// #[Route(path: '/notification/method/updateAllAsRead', methods: ['POST'])]
class UpdateAllAsReadController extends AbstractController
{

    // public function __construct(
    //     private MessageBusInterface $messageBus,
    //     private ControllerHelper $controllerHelper,
    // )
    // {
    // }

    // public function __invoke()
    // {
    //     $command = new UpdateAllAsRead(
    //         $this->controllerHelper->getCurrentUserEntity()
    //     );

    //     $this->messageBus->dispatch($command);

    //     return new AcceptedResponse();
    // }

}
