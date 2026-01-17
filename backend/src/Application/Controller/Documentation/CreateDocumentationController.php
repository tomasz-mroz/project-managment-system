<?php


namespace App\Application\Controller\Documentation;


use App\Application\Common\ControllerHelper;
use App\Application\CQRS\Command\Documentation\CreateDocumentation;
use App\Application\Form\Form\Documentation\CreateDocumentationForm;
use App\Application\Response\UuidResponse;
use App\Application\Security\Security;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\Messenger\MessageBusInterface;
use Symfony\Component\Routing\Annotation\Route;

#[Route(path: '/documentation', methods: ['POST'])]
#[Security(module: Security::MODULE_DOCUMENTATION, permission: Security::LIMITED_READ)]
class CreateDocumentationController extends AbstractController
{
    public function __construct(
        private MessageBusInterface $messageBus,
        private ControllerHelper $controllerHelper,
    )
    {
    }

    public function __invoke(): UuidResponse
    {
        /** @var CreateDocumentation $command */
        $command = $this->controllerHelper->createAndSubmit(
            command: CreateDocumentation::class,
            form: CreateDocumentationForm::class,
            validate: true,
            constructorArgument: $this->controllerHelper->getCurrentUserEntity(),
        );


        $this->messageBus->dispatch($command);

        return new UuidResponse($command);
    }
}
