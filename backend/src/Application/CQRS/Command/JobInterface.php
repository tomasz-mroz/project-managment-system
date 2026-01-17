<?php

namespace App\Application\CQRS\Command;

use App\Domain\Entity\Job;

interface JobInterface
{

    public function setJob(Job $job): void;
}
