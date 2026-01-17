<?php


namespace App\Application\CQRS\Command\Task;

use App\Domain\Entity\Task;
use App\Domain\Entity\User;

class EditTask extends CreateTask
{

    public function __construct(private Task $task, private ?User $user)
    {
        parent::__construct($this->user);

        $this->uuid = (string) $task->getUuid();
    }
    /**
     * @return User|null
     */
    public function getUser(): ?User
    {
        return $this->user;
    }

    /**
     * @return Task
     */
    public function getTask(): Task
    {
        return $this->task;
    }
}
