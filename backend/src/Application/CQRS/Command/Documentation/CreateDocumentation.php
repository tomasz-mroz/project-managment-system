<?php

namespace App\Application\CQRS\Command\Documentation;


use App\Application\CQRS\Command\DocumentationDetail;
use App\Application\CQRS\UuidResource;
use App\Domain\Entity\Dictionary;
use App\Domain\Entity\User;
use Doctrine\Common\Collections\Collection;
use Ramsey\Uuid\Uuid;
use Symfony\Component\Validator\Constraints as Assert;

class CreateDocumentation implements UuidResource
{

    private string $uuid;

    /**
     * @var string
     * @Assert\NotBlank(message="any.not_blank")
     */
    private string $documentationName;


    /**
     * @var int
     */
    private int $type;

    /**
     * @var \DateTime|null
     * @Assert\NotBlank(message="any.not_blank")
     */
    private ?\DateTime $startAt = null;

    /**
     * @var \DateTime|null
     */
    private ?\DateTime $endAt = null;

    /**
     * @var string|null
     */
    private? string $shortContent = null;

    /**
     * @var string|null
     */
    private ?string $longContent = null;

    /**
     * @var Dictionary
     * @Assert\NotBlank(message="any.not_blank")
     * @\App\Application\Validator\Dictionary(dictType="post_status")
     */
    private Dictionary $status;

    /**
     * @var string|null
     */
    private ?string $filenameShort = null;

    /**
     * @var string|null
     */
    private ?string $contentShort = null;


    /**
     * @var string|null
     */
    private ?string $filenameLong = null;


    /**
     * @var string|null
     */
    private ?string $contentLong = null;

    /**
     * @var string|null
     */
    private ?string $filenameAttachment = null;


    /**
     * @var string|null
     */
    private ?string $contentAttachment = null;

    /**
     * @var PostDetail[]
     */
    private array $postDetails = [];

    /**
     * @var array|null
     */
    private ?array $users = null ;


    public function __construct(
        private ?User $user = null,
    )
    {
        $this->uuid = Uuid::uuid4();
    }

    /**
     * @return string
     */
    public function getUuid(): string
    {
        return $this->uuid;
    }

    /**
     * @return string
     */
    public function getDocumentationName(): string
    {
        return $this->documentationName;
    }

    /**
     * @param string $documentationName
     * @return void
     */
    public function setDocumentationName(string $documentationName): void
    {
        $this->documentationName = $documentationName;
    }

    /**
     * @return int
     */
    public function getType(): int
    {
        return $this->type;
    }

    /**
     * @param int $type
     * @return void
     */
    public function setType(int $type): void
    {
        $this->type = $type;
    }

    /**
     * @return \DateTime|null
     */
    public function getStartAt(): ?\DateTime
    {
        return $this->startAt;
    }

    /**
     * @param \DateTime|null $startAt
     * @return void
     */
    public function setStartAt(?\DateTime $startAt): void
    {
        $this->startAt = $startAt;
    }

    /**
     * @return \DateTime|null
     */
    public function getEndAt(): ?\DateTime
    {
        return $this->endAt;
    }

    /**
     * @param \DateTime|null $endAt
     * @return void
     */
    public function setEndAt(?\DateTime $endAt): void
    {
        $this->endAt = $endAt;
    }

    /**
     * @return string|null
     */
    public function getShortContent(): ?string
    {
        return $this->shortContent;
    }

    /**
     * @param string|null $shortContent
     * @return void
     */
    public function setShortContent(?string $shortContent): void
    {
        $this->shortContent = $shortContent;
    }

    /**
     * @return string|null
     */
    public function getLongContent(): ?string
    {
        return $this->longContent;
    }

    /**
     * @param string|null $longContent
     * @return void
     */
    public function setLongContent(?string $longContent): void
    {
        $this->longContent = $longContent;
    }

    /**
     * @return User|null
     */
    public function getUser(): ?User
    {
        return $this->user;
    }

    /**
     * @param User|null $user
     * @return void
     */
    public function setUser(?User $user): void
    {
        $this->user = $user;
    }

    /**
     * @return Dictionary
     */
    public function getStatus(): Dictionary
    {
        return $this->status;
    }

    /**
     * @param Dictionary $status
     * @return void
     */
    public function setStatus(Dictionary $status): void
    {
        $this->status = $status;
    }

    /**
     * @return string|null
     */
    public function getFilenameShort(): ?string
    {
        return $this->filenameShort;
    }

    /**
     * @param string|null $filenameShort
     * @return void
     */
    public function setFilenameShort(?string $filenameShort): void
    {
        $this->filenameShort = $filenameShort;
    }

    /**
     * @return string|null
     */
    public function getContentShort(): ?string
    {
        return $this->contentShort;
    }

    /**
     * @param string|null $contentShort
     * @return void
     */
    public function setContentShort(?string $contentShort): void
    {
        $this->contentShort = $contentShort;
    }

    /**
     * @return string|null
     */
    public function getFilenameLong(): ?string
    {
        return $this->filenameLong;
    }

    /**
     * @param string|null $filenameLong
     * @return void
     */
    public function setFilenameLong(?string $filenameLong): void
    {
        $this->filenameLong = $filenameLong;
    }

    /**
     * @return string|null
     */
    public function getContentLong(): ?string
    {
        return $this->contentLong;
    }

    /**
     * @param string|null $contentLong
     * @return void
     */
    public function setContentLong(?string $contentLong): void
    {
        $this->contentLong = $contentLong;
    }

    /**
     * @return string|null
     */
    public function getFilenameAttachment(): ?string
    {
        return $this->filenameAttachment;
    }

    /**
     * @param string|null $filenameAttachment
     * @return void
     */
    public function setFilenameAttachment(?string $filenameAttachment): void
    {
        $this->filenameAttachment = $filenameAttachment;
    }

    /**
     * @return string|null
     */
    public function getContentAttachment(): ?string
    {
        return $this->contentAttachment;
    }

    /**
     * @param string|null $contentAttachment
     * @return void
     */
    public function setContentAttachment(?string $contentAttachment): void
    {
        $this->contentAttachment = $contentAttachment;
    }

    /**
     * @return DocumentationDetail[]
     */
    public function getDocumentationDetails(): array
    {
        return $this->documentationDetails;
    }

    /**
     * @param array $documentationDetails
     * @return void
     */
    public function setPostDetails(array $documentationDetails): void
    {
        $this->documentationDetails = $documentationDetails;
    }

    /**
     * @return array|null
     */
    public function getUsers(): ?array
    {
        return $this->users;
    }

    /**
     * @param array|null $users
     * @return void
     */
    public function setUsers(?array $users): void
    {
        $this->users = $users;
    }


}
