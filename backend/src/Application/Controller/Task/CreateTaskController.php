<?php


namespace App\Application\Controller\Task;


use App\Application\Common\ControllerHelper;
use App\Application\CQRS\Command\Task\CreateTask;
use App\Application\Form\Task\CreateTaskForm;
use App\Application\Response\UuidResponse;
use App\Application\Security\Security;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\Messenger\MessageBusInterface;
use Symfony\Component\Routing\Annotation\Route;

#[Route(path: '/task', methods: ['POST'])]
#[Security(module: Security::MODULE_TASK, permission: Security::WRITE)]
class CreateTaskController extends AbstractController
{
    public function __construct(
        private MessageBusInterface $messageBus,
        private ControllerHelper $controllerHelper,
    )
    {
    }

    public function __invoke(): UuidResponse
    {
        /** @var CreateTask $command */
        $command = $this->controllerHelper->createAndSubmit(
            command: CreateTask::class,
            form: CreateTaskForm::class,
            validate: true,
            constructorArgument: $this->controllerHelper->getCurrentUserEntity(),
        );


        $this->messageBus->dispatch($command);

        return new UuidResponse($command);
    }
}
