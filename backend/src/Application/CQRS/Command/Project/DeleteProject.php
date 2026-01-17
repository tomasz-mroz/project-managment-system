<?php


 namespace App\Application\CQRS\Command\Project;


use App\Domain\Entity\Project;

 class DeleteProject
 {

    public function __construct(
        private Project $project,
    )
    {
    }

    /**
     * @return Project
     */
    public function getProject(): Project
    {
        return $this->project;
    }

 }
