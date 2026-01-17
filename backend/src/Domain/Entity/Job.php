<?php

namespace App\Domain\Entity;

use DateTime;
use Doctrine\ORM\Mapping as ORM;
use JMS\Serializer\Annotation as Serializer;

/**
 * @ORM\Entity()
 * @ORM\Table(name="job")
 */
class Job
{

    /**
     * @var string|null
     * @ORM\Column(type="string")
     * @ORM\Id()
     */
    private ?string $uuid;

    /**
     * @var string
     * @ORM\Column(type="string")
     */
    private string $commandClass;

    /**
     * @var array
     * @ORM\Column(type="array")
     */
    private array $parameters;

    /**
     * @var int
     * @ORM\Column(type="integer")
     */
    private int $runTries = 0;

    /**
     * @var int
     * @ORM\Column(type="integer")
     */
    private int $progress = 0;

    /**
     * @var bool
     * @ORM\Column(type="boolean")
     */
    private bool $success = false;

    /**
     * @var string|null
     * @ORM\Column(type="text", nullable=true)
     */
    private ?string $output = null;

    /**
     * @var int|null
     * @ORM\Column(type="integer", nullable=true)
     */
    private ?int $exitCode = null;

    /**
     * @var string|null
     * @ORM\Column(type="string", nullable=true)
     */
    private ?string $fileLocation = null;

    /**
     * @var string|null
     * @ORM\Column(type="string", nullable=true)
     */
    private ?string $fileName = null;

    /**
     * @var User|null
     * @ORM\ManyToOne(targetEntity="App\Domain\Entity\User")
     * @ORM\JoinColumn(name="called_by_id", referencedColumnName="uuid")
     */
    private ?User $calledBy = null;

    /**
     * @var int
     * @ORM\Column(type="integer")
     */
    private int $executionTime = 0;

    /**
     * @var DateTime
     * @ORM\Column(type="datetime", nullable=true)
     */
    private DateTime $requestedAt;

    public function __construct()
    {
        $this->requestedAt = new DateTime();
    }

    /**
     * @return string|null
     */
    public function getUuid(): ?string
    {
        return $this->uuid;
    }

    /**
     * @param string|null $uuid
     */
    public function setUuid(?string $uuid): void
    {
        $this->uuid = $uuid;
    }

    /**
     * @return string
     */
    public function getCommandClass(): string
    {
        return $this->commandClass;
    }

    /**
     * @param string $commandClass
     */
    public function setCommandClass(string $commandClass): void
    {
        $this->commandClass = $commandClass;
    }

    /**
     * @return array
     */
    public function getParameters(): array
    {
        return $this->parameters;
    }

    /**
     * @param array $parameters
     */
    public function setParameters(array $parameters): void
    {
        $this->parameters = $parameters;
    }

    /**
     * @return bool
     */
    public function isSuccess(): bool
    {
        return $this->success;
    }

    /**
     * @param bool $success
     */
    public function setSuccess(bool $success): void
    {
        $this->success = $success;
    }

    /**
     * @return string|null
     */
    public function getOutput(): ?string
    {
        return $this->output;
    }

    /**
     * @param string|null $output
     */
    public function setOutput(?string $output): void
    {
        $this->output = $output;
    }

    /**
     * @return int
     */
    public function getRunTries(): int
    {
        return $this->runTries;
    }

    /**
     * @param int $runTries
     */
    public function setRunTries(int $runTries): void
    {
        $this->runTries = $runTries;
    }

    /**
     * @return int
     */
    public function getProgress(): int
    {
        return $this->progress;
    }

    /**
     * @param int $progress
     */
    public function setProgress(int $progress): void
    {
        $this->progress = $progress;
    }

    /**
     * @return string|null
     */
    public function getFileLocation(): ?string
    {
        return $this->fileLocation;
    }

    /**
     * @param string|null $fileLocation
     */
    public function setFileLocation(?string $fileLocation): void
    {
        $this->fileLocation = $fileLocation;
    }

    /**
     * @return string|null
     */
    public function getFileName(): ?string
    {
        return $this->fileName;
    }

    /**
     * @param string|null $fileName
     */
    public function setFileName(?string $fileName): void
    {
        $this->fileName = $fileName;
    }

    /**
     * @return User|null
     */
    public function getCalledBy(): ?User
    {
        return $this->calledBy;
    }

    /**
     * @param User|null $calledBy
     */
    public function setCalledBy(?User $calledBy): void
    {
        $this->calledBy = $calledBy;
    }

    /**
     * @return int|null
     */
    public function getExitCode(): ?int
    {
        return $this->exitCode;
    }

    /**
     * @param int|null $exitCode
     */
    public function setExitCode(?int $exitCode): void
    {
        $this->exitCode = $exitCode;
    }

    /**
     * @return int
     */
    public function getExecutionTime(): int
    {
        return $this->executionTime;
    }

    /**
     * @param int $executionTime
     */
    public function setExecutionTime(int $executionTime): void
    {
        $this->executionTime = $executionTime;
    }

    /**
     * @return DateTime
     */
    public function getRequestedAt(): DateTime
    {
        return $this->requestedAt;
    }

    /**
     * @param DateTime $requestedAt
     */
    public function setRequestedAt(DateTime $requestedAt): void
    {
        $this->requestedAt = $requestedAt;
    }

}
