<?php


namespace App\Application\CQRS\Command\Task;


use App\Domain\Entity\Task;

class DeleteTask
{

    public function __construct(
        private Task $task,
    )
    {
    }

    /**
     * @return Task
     */
    public function getTask(): Task
    {
        return $this->task;
    }

}
