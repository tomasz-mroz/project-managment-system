<?php


 namespace App\Application\CQRS\Command\Project;

use App\Domain\Entity\Project;
use App\Domain\Entity\Users;

class EditProject extends CreateProject
 {

    public function __construct(private Project $project, private ?User $user)
    {
        parent::__construct($this->user);

        $this->uuid = (string) $project->getUuid();
    }
    /**
     * @return User|null
     */
    public function getUser(): ?User
    {
        return $this->user;
    }

    /**
     * @return Project
     */
    public function getProject(): Project
    {
        return $this->project;
   }
}
