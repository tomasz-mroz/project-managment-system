<?php

namespace App\Application\CQRS\CommandHandler\Task;

use App\Application\CQRS\Command\Task\CreateTask;
use App\Application\CQRS\Command\Task\EditTask;
use App\Application\CQRS\CommandHandlerInterface;
use App\Domain\Entity\Task;
use App\Domain\PersistenceInterface;
use DateTime;
use Doctrine\Common\Collections\ArrayCollection;

class ManipulateTaskHandler implements CommandHandlerInterface
{
    public function __construct(
        private PersistenceInterface $persistence,
    )
    {
    }

    public function __invoke(CreateTask|EditTask $command)
    {
        if ($command instanceof EditTask) {
            $task = $command->getTask();
            $task->setUpdatedAt(new DateTime());
            $task->getUsers()->clear();
            if ($command->getUsers() !== null) {
                foreach ($command->getUsers() as $user) {
                    $task->getUsers()->add($user);
                }
            }

        } else {
            $task = new Task();
            $task->setUuid($command->getUuid());
            $task->setCreatedBy($command->getUser());
            $task->setCreatedAt(new DateTime());
            if (method_exists($task, 'setUsers')) {
                $task->setUsers(new ArrayCollection());
            }
        }

        $task->setStartDate($command->getStartDate());
        $task->setDescription($command->getDescription());
        $task->setPriority($command->getPriority());
        $task->setStatus($command->getStatus());
        if ($command->getUsers() !== null) {
            foreach ($command->getUsers() as $user) {
                $task->getUsers()->add($user);
            }
        }
        $task->setProject($command->getProject());

        $this->persistence->persist($task);
        $this->persistence->flush();
    }
}