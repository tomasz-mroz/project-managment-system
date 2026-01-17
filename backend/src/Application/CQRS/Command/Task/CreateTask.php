<?php

namespace App\Application\CQRS\Command\Task;

use App\Application\CQRS\UuidResource;
use App\Domain\Entity\Dictionary;
use App\Domain\Entity\Project;
use App\Domain\Entity\User;
use Ramsey\Uuid\Uuid;
use DateTime;
use Doctrine\Common\Collections\Collection;
use Symfony\Component\Validator\Constraints as Assert;


/**
 * Class CreateTask
 * @package App\Application\CQRS\Command\Task
 */
class CreateTask implements UuidResource
{
    private string $uuid;

    /**
     * @var Project|null
     */
    private ?Project $project = null;

    private ?Dictionary $priority = null;

    private ?Dictionary $status = null;



    /**
     * @var string|null
     */
    private ?string $name = null;
    private ?string $description = null;

    private ?Collection $users = null;

    public function __construct(private ?User $user = null)
    {
        $this->uuid = Uuid::uuid4()->toString();
    }

    public function getUuid(): string
    {
        return $this->uuid;
    }


    /**
     * @return string|null
     */
    public function getDescription(): ?string
    {
        return $this->description;
    }

    /**
     * @param string|null $description
     */
    public function setDescription(?string $description): void
    {
        $this->description = $description;
    }

    /**
     * @return Project|null
     */
    public function getProject(): ?Project
    {
        return $this->project;
    }

    /**
     * @param Project|null $project
     * @return void
     */
    public function setProject(?Project $project): void
    {
        $this->project = $project;
    }




    /**
     * @return Dictionary|null
     */
    public function getPriority(): ?Dictionary
    {
        return $this->priority;
    }

    /**
     * @param Dictionary|null $priority
     * @return void
     */
    public function setPriority(?Dictionary $priority): void
    {
        $this->priority = $priority;
    }

    /**
     * @return Dictionary|null
     */
    public function getStatus(): ?Dictionary
    {
        return $this->status;
    }

    /**
     * @param Dictionary|null $status
     * @return void
     */
    public function setStatus(?Dictionary $status): void
    {
        $this->status = $status;
    }


    /**
     * @return User|null
     */
    public function getUser(): ?User
    {
        return $this->user;
    }

    /**
     * @return Collection|null
     */
    public function getUsers(): ?Collection
    {
        return $this->users;
    }

    /**
     * @param Collection|null $users
     */
    public function setUsers(?Collection $users): void
    {
        $this->users = $users;
    }

}