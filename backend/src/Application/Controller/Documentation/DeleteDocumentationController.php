<?php

namespace App\Application\Controller\Documentation;

use App\Application\CQRS\Command\Documentation\DeleteDocumentation;
use App\Application\Response\AcceptedResponse;
use App\Application\Security\Security;
use App\Application\Security\Voter\Permissions;
use App\Domain\Entity\Documentation;
use App\Infrastructure\Doctrine\Repository\DocumentationRepository;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\Messenger\MessageBusInterface;
use Symfony\Component\Routing\Annotation\Route;

#[Route(path: '/documentation/{documentationId}', methods: ['DELETE'])]
#[Security(module: Security::MODULE_DOCUMENTATION, permission: Security::LIMITED_READ)]
class DeleteDocumentationController extends AbstractController
{
    public function __construct(
        private MessageBusInterface $messageBus,
    ) {
    }

    public function __invoke(Documentation $documentation): AcceptedResponse
    {

         $this->denyAccessUnlessGranted(Permissions::MANAGE, $documentation);

        $command = new DeleteDocumentation($documentation);
        $this->messageBus->dispatch($command);

        return new AcceptedResponse();
    }
}