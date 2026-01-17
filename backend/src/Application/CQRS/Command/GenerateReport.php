<?php

namespace App\Application\CQRS\Command;

use App\Application\CQRS\UuidResource;
use App\Domain\Entity\User;
use Ramsey\Uuid\Uuid;

class GenerateReport implements UuidResource
{

    private string $uuid;

    public function __construct(
        private string $queryClass,
        private string $paramsClass,
        private array $queryParameters,
        private User $calledByUser,
        private Profile $calledByProfile,
    )
    {
        $this->uuid = Uuid::uuid4()->toString();
    }

    public function getUuid(): string
    {
        return $this->uuid;
    }

    /**
     * @return string
     */
    public function getQueryClass(): string
    {
        return $this->queryClass;
    }

    /**
     * @return array
     */
    public function getQueryParameters(): array
    {
        return $this->queryParameters;
    }

    /**
     * @return User
     */
    public function getCalledByUser(): User
    {
        return $this->calledByUser;
    }

    /**
     * @return Profile
     */
    public function getCalledByProfile(): Profile
    {
        return $this->calledByProfile;
    }

    /**
     * @return string
     */
    public function getParamsClass(): string
    {
        return $this->paramsClass;
    }

}
