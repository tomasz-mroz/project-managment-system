<?php

namespace App\Application\CQRS\Command\Comment;

use App\Application\CQRS\UuidResource;
use App\Domain\Entity\User;
use Ramsey\Uuid\Uuid;
use DateTime;
use Doctrine\Common\Collections\Collection;
use Symfony\Component\Validator\Constraints as Assert;


/**
 * Class CreateComment
 * @package App\Application\CQRS\Command\Comment
 */
class CreateComment implements UuidResource
{
    private string $uuid;

    /**
     * @var string|null
     */
    private ?string $Data = null;

    /**
     * @var string|null
     */
    private ?string $Content = null;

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
    public function getData(): ?string
    {
        return $this->data;
    }

    /**
     * @param string|null $data
     */
    public function setData(?string $data): void
    {
        $this->data = $data;
    }

     /**
     * @return string|null
     */
    public function getContent(): ?string
    {
        return $this->content;
    }

    /**
     * @param string|null $content
     */
    public function setContent(?string $content): void
    {
        $this->content = $content;
    }

    /**
     * @return User|null
     */
    public function getUser(): ?User
    {
        return $this->user;
    }

}