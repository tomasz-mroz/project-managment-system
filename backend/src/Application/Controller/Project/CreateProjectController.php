<?php

namespace App\Application\Controller\Project;

use App\Application\Common\ControllerHelper;
use App\Application\CQRS\Command\Project\CreateProject;
use App\Application\Form\Project\CreateProjectForm;
use App\Application\Response\UuidResponse;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\Routing\Annotation\Route;
use Symfony\Component\Messenger\MessageBusInterface;

class CreateProjectController extends AbstractController
{
    public function __construct(
        private ControllerHelper $controllerHelper,
        private MessageBusInterface $messageBus,
    ) {
    }

    #[Route('/api/project', name: 'api_project_create', methods: ['POST'])]  // PRZENIEŚ TUTAJ!
    public function __invoke(): UuidResponse
    {
        dump('lpmtrfasf');
        /** @var CreateProject $command */
        $command = $this->controllerHelper->createAndSubmit(
            command: CreateProject::class,
            form: CreateProjectForm::class,
            validate: true,
            constructorArgument: $this->controllerHelper->getCurrentUserEntity(),
        );

        $this->messageBus->dispatch($command);

        return new UuidResponse($command);
    }
}
