<?php

namespace App\Domain\Repository;

use App\Domain\Entity\Job;
use App\Domain\Exception\EntityNotFoundException;
use DateTime;

interface JobRepositoryInterface
{

    /**
     * @param string $uuid
     * @return Job
     * @throws EntityNotFoundException
     */
    public function find(string $uuid): Job;

    /**
     * @param DateTime $date
     * @return Job[]
     */
    public function findOlderThan(DateTime $date): array;

}
