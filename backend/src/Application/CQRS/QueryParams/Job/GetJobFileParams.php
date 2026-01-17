<?php

namespace App\Application\CQRS\QueryParams\Job;

use App\Domain\Entity\Job;

class GetJobFileParams
{

    public function __construct(
        private Job $job,
    )
    {
    }

    /**
     * @return Job
     */
    public function getJob(): Job
    {
        return $this->job;
    }

}
