<?php


namespace App\Application\Controller\Documentation;

use App\Application\Common\ControllerHelper;
use App\Application\CQRS\Command\Documentation\EditDocumentation;
use App\Application\Form\Form\Documentation\EditDocumentationForm;
use App\Application\Response\UuidResponse;
use App\Application\Security\Security;
use App\Application\Security\Voter\Permissions;
use App\Domain\Entity\Documentation;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\Messenger\MessageBusInterface;
use Symfony\Component\Routing\Annotation\Route;

#[Route(path: '/documentation/{documentationId}', methods: ['PUT'])]
#[Security(module: Security::MODULE_DOCUMENTATION, permission: Security::LIMITED_READ)]
class EditDocumentationController extends AbstractController
{
    public function __construct(
        private MessageBusInterface $messageBus,
        private ControllerHelper $controllerHelper,
    )
    {
    }

    public function __invoke(Documentation $documentation): UuidResponse
    {
        $this->denyAccessUnlessGranted(Permissions::MANAGE, $documentation);


        /** @var EditDocumentation $command */
        $command = $this->controllerHelper->createAndSubmit(
            command: EditDocumentation::class,
            form: EditDocumentationForm::class,
            validate: true,
            constructorArgument: $documentation,
            secondConstructorArgument: $this->controllerHelper->getCurrentUserEntity(),
        );

        $this->messageBus->dispatch($command);

        return new UuidResponse($command);
    }
}
