<?php


namespace App\Application\Controller\Project;


// use App\Application\Common\ControllerHelper;
// use App\Application\CQRS\Command\Project\DeleteProject;
// use App\Application\Response\AcceptedResponse;
// use App\Application\Security\Security;
// use App\Application\Security\Voter\Permissions;
// use App\Domain\Entity\Project;
// use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
// use Symfony\Component\Messenger\MessageBusInterface;
// use Symfony\Component\Routing\Annotation\Route;

// #[Route(path: '/project/{projectId}', methods: ['DELETE'])]
// #[Security(module: Security::MODULE_PROJECT, permission: Security::FULL)]
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;

class DeleteProjectController extends AbstractController
{

//     public function __construct(
//         private MessageBusInterface $messageBus,
//         private ControllerHelper $controllerHelper,
//     )
//     {
//     }

//     public function __invoke(Project $project)
//     {
//         $this->denyAccessUnlessGranted(Permissions::MANAGE, $project);

//         $command = new DeleteProject($project, $this->controllerHelper->getCurrentUserEntity());
//         $this->messageBus->dispatch($command);

//         return new AcceptedResponse();
//     }
}
