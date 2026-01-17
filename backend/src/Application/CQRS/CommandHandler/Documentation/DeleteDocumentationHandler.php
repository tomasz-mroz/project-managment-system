<?php

namespace App\Application\CQRS\CommandHandler\Documentation;

use App\Application\CQRS\Command\Documentation\DeleteDocumentation;
use App\Application\CQRS\CommandHandlerInterface;
use App\Application\Service\ChangeDetector;
use App\Application\Common\ControllerHelper;
use App\Domain\PersistenceInterface;

class DeleteDocumentationHandler implements CommandHandlerInterface
{
    public function __construct(
        private PersistenceInterface $persistence,
        private ChangeDetector $changeDetector,
        private ControllerHelper $controllerHelper,
    ) {
    }

    public function __invoke(DeleteDocumentation $command)
    {
        $documentation = $command->getDocumentation();
        $this->changeDetector->createDeletedLogNote(
            $documentation,
            $documentation->getUuid(),
            $this->controllerHelper->getCurrentUserEntity(),
            'Dokumentacja: ' . $documentation->getName() .
            ' | ' .
            $documentation->getCreatedBy()
        );
        $this->persistence->remove($documentation);
        $this->persistence->flush();
    }
}