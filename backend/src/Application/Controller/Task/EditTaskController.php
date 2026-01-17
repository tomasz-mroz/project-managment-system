<?php


namespace App\Application\Controller\Task;

use App\Application\Common\ControllerHelper;
use App\Application\CQRS\Command\Task\EditTask;
use App\Application\Form\Task\EditTaskForm;
use App\Application\Response\UuidResponse;
use App\Application\Security\Security;
use App\Application\Security\Voter\Permissions;
use App\Domain\Entity\Task;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\Messenger\MessageBusInterface;
use Symfony\Component\Routing\Annotation\Route;

#[Route(path: '/task/{taskId}', methods: ['PUT'])]
#[Security(module: Security::MODULE_TASK, permission: Security::WRITE)]
class EditTaskController extends AbstractController
{
    public function __construct(
        private MessageBusInterface $messageBus,
        private ControllerHelper $controllerHelper,
    )
    {
    }

    public function __invoke(Task $task): UuidResponse
    {
        $this->denyAccessUnlessGranted(Permissions::MANAGE, $task);


        /** @var EditTask $command */
        $command = $this->controllerHelper->createAndSubmit(
            command: EditTask::class,
            form: EditTaskForm::class,
            validate: true,
            constructorArgument: $task,
            secondConstructorArgument: $this->controllerHelper->getCurrentUserEntity(),
        );

        $this->messageBus->dispatch($command);

        return new UuidResponse($command);
    }
}
