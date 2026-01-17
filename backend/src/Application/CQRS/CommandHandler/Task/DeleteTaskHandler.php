<?php

namespace App\Application\CQRS\CommandHandler\Task;

use App\Application\CQRS\Command\Task\DeleteTask;
use App\Application\CQRS\CommandHandlerInterface;
use App\Application\Service\ChangeDetector;
use App\Application\Common\ControllerHelper;
use App\Domain\PersistenceInterface;

class DeleteTaskHandler implements CommandHandlerInterface
{
    public function __construct(
        private PersistenceInterface $persistence,
        private ChangeDetector $changeDetector,
        private ControllerHelper $controllerHelper,
    ) {
    }

    public function __invoke(DeleteTask $command)
    {
        $task = $command->getTask();
        $this->changeDetector->createDeletedLogNote(
            $task,
            $task->getUuid(),
            $this->controllerHelper->getCurrentUserEntity(),
            'Nazwa zadania: ' . $task->getName() .
            ' | ' .
            $task->getProject()?->getProjectName().
        );
        $this->persistence->remove($task);
        $this->persistence->flush();
    }
}