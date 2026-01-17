<?php

namespace App\Application\Controller\Task;

use App\Application\CQRS\Command\Task\DeleteTask;
use App\Application\Response\AcceptedResponse;
use App\Application\Security\Security;
use App\Application\Security\Voter\Permissions;
use App\Domain\Entity\Task;
use App\Infrastructure\Doctrine\Repository\TaskRepository;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\Messenger\MessageBusInterface;
use Symfony\Component\Routing\Annotation\Route;

#[Route(path: '/task/{taskId}', methods: ['DELETE'])]
#[Security(module: Security::MODULE_TASK, permission: Security::WRITE)]
class DeleteTaskController extends AbstractController
{
    public function __construct(
        private MessageBusInterface $messageBus,
    ) {
    }

    public function __invoke(Task $task): AcceptedResponse
    {

         $this->denyAccessUnlessGranted(Permissions::MANAGE, $task);

        $command = new DeleteTask($task);
        $this->messageBus->dispatch($command);

        return new AcceptedResponse();
    }
}