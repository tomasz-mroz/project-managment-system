<?php


namespace App\Application\Controller\Comment;


use App\Application\Common\ControllerHelper;
use App\Application\CQRS\Command\Comment\CreateComment;
use App\Application\Form\Comment\CreateCommentForm;
use App\Application\Response\UuidResponse;
use App\Application\Security\Security;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\Messenger\MessageBusInterface;
use Symfony\Component\Routing\Annotation\Route;

#[Route(path: '/comment', methods: ['POST'])]
#[Security(module: Security::MODULE_TASK, permission: Security::WRITE)]
class CreateCommentController extends AbstractController
{
    public function __construct(
        private MessageBusInterface $messageBus,
        private ControllerHelper $controllerHelper,
    )
    {
    }

    public function __invoke(): UuidResponse
    {
        /** @var CreateComment $command */
        $command = $this->controllerHelper->createAndSubmit(
            command: CreateComment::class,
            form: CreateCommentForm::class,
            validate: true,
            constructorArgument: $this->controllerHelper->getCurrentUserEntity(),
        );


        $this->messageBus->dispatch($command);

        return new UuidResponse($command);
    }
}
