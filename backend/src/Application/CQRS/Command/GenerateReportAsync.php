<?php

namespace App\Application\CQRS\Command;

use App\Domain\Entity\Job;
use JMS\Serializer\Annotation as Serializer;

class GenerateReportAsync implements JobInterface
{
    /**
     * @var array
     * @Serializer\Type("array")
     */
    private array $queryParameters = [];

    /**
     * @var string
     * @Serializer\Type("string")
     */
    private string $queryClass = '';

    /**
     * @var string
     * @Serializer\Type("string")
     */
    private string $paramsClass;


    private Job $job;

    public function setJob(Job $job): void
    {
        $this->job = $job;
    }

    /**
     * @return Job
     */
    public function getJob(): Job
    {
        return $this->job;
    }

    /**
     * @return array
     */
    public function getQueryParameters(): array
    {
        return $this->queryParameters;
    }

    /**
     * @return string
     */
    public function getQueryClass(): string
    {
        return $this->queryClass;
    }


    /**
     * @param array $queryParameters
     */
    public function setQueryParameters(array $queryParameters): void
    {
        $this->queryParameters = $queryParameters;
    }

    /**
     * @param string $queryClass
     */
    public function setQueryClass(string $queryClass): void
    {
        $this->queryClass = $queryClass;
    }


    /**
     * @return string
     */
    public function getParamsClass(): string
    {
        return $this->paramsClass;
    }

    /**
     * @param string $paramsClass
     */
    public function setParamsClass(string $paramsClass): void
    {
        $this->paramsClass = $paramsClass;
    }


}
