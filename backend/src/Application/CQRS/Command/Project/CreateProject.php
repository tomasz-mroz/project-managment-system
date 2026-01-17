<?php

namespace App\Application\CQRS\Command\Project;

use App\Application\CQRS\UuidResource;
use Symfony\Component\Uid\Uuid;
use Symfony\Component\Uid\UuidV7;

class CreateProject implements UuidResource
{
    private ?Uuid $uuid = null;

    private ?string $name = null;

    private ?\DateTime $startDate = null;

    private ?\DateTime $endDate = null;

    private ?string $status =null;

    private ?string $priority =null;

    private ?string $description =null;


    public function __construct()
    {
        $this->uuid = new UuidV7();
    }


    public function getUuid(): Uuid
    {
        return $this->uuid;
    }

    public function setUuid(?Uuid $uuid): void
    {
        $this->uuid = $uuid;
    }

    public function getName(): ?string
    {
        return $this->name;
    }

    public function setName(?string $name): void
    {
        $this->name = $name;
    }

    public function getStartDate(): ?\DateTime
    {
        return $this->startDate;
    }

    public function setStartDate(?\DateTime $startDate): void
    {
        $this->startDate = $startDate;
    }

    public function getEndDate(): ?\DateTime
    {
        return $this->endDate;
    }

    public function setEndDate(?\DateTime $endDate): void
    {
        $this->endDate = $endDate;
    }

    public function getStatus(): ?string
    {
        return $this->status;
    }

    public function setStatus(?string $status): void
    {
        $this->status = $status;
    }

    public function getPriority(): ?string
    {
        return $this->priority;
    }

    public function setPriority(?string $priority): void
    {
        $this->priority = $priority;
    }

    public function getDescription(): ?string
    {
        return $this->description;
    }

    public function setDescription(?string $description): void
    {
        $this->description = $description;
    }

}
