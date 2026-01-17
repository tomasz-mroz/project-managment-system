<?php


namespace App\Domain\Entity;

use DateTime;
use Doctrine\ORM\Mapping as ORM;
use JMS\Serializer\Annotation as Serializer;

/**
 * Class LogToday
 * @package App\Domain\Entity
 *
 * @ORM\Entity()
 * @ORM\Table(name="log_today", indexes={
 *          @ORM\Index(name="entity", columns={"entity", "entity_id"})
 *     })
 */
class LogToday
{

    const ENTITY_PROJECT = 'project';

    /**
     * @var int|null
     * @ORM\GeneratedValue(strategy="AUTO")
     * @ORM\Id()
     * @ORM\Column(type="integer")
     */
    private ?int $id;

    /**
     * @var User|null
     * @ORM\ManyToOne(targetEntity="App\Domain\Entity\User")
     * @ORM\JoinColumn(name="user_id", referencedColumnName="uuid")
     */
    private ?User $user = null;

    /**
     * @var DateTime
     * @ORM\Column(type="datetime")
     */
    private DateTime $createdAt;

    /**
     * @var string
     * @ORM\Column(type="string")
     * @Serializer\Exclude()
     */
    private string $entity;

    /**
     * @var string
     * @ORM\Column(type="string")
     */
    private string $entityId;

    /**
     * @var array
     * @ORM\Column(type="array")
     * @Serializer\Exclude()
     */
    private array $previous;

    /**
     * @var array
     * @ORM\Column(type="array")
     * @Serializer\Exclude()
     */
    private array $changes;

    /**
     * @var string|null
     * @ORM\Column(type="string", nullable=true)
     */
    private ?string $note = null;

    public function __construct()
    {
        $this->createdAt = new DateTime();
    }

    /**
     * @return int|null
     */
    public function getId(): ?int
    {
        return $this->id;
    }

    /**
     * @param int|null $id
     */
    public function setId(?int $id): void
    {
        $this->id = $id;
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
     */
    public function setUser(?User $user): void
    {
        $this->user = $user;
    }

    /**
     * @return DateTime
     */
    public function getCreatedAt(): DateTime
    {
        return $this->createdAt;
    }

    /**
     * @param DateTime $createdAt
     */
    public function setCreatedAt(DateTime $createdAt): void
    {
        $this->createdAt = $createdAt;
    }

    /**
     * @return string
     */
    public function getEntity(): string
    {
        return $this->entity;
    }

    /**
     * @param string $entity
     */
    public function setEntity(string $entity): void
    {
        $this->entity = $entity;
    }

    /**
     * @return array
     */
    public function getChanges(): array
    {
        return $this->changes;
    }

    /**
     * @param array $changes
     */
    public function setChanges(array $changes): void
    {
        $this->changes = $changes;
    }

    /**
     * @return string
     */
    public function getEntityId(): string
    {
        return $this->entityId;
    }

    /**
     * @param string $entityId
     */
    public function setEntityId(string $entityId): void
    {
        $this->entityId = $entityId;
    }

    /**
     * @return array
     */
    public function getPrevious(): array
    {
        return $this->previous;
    }

    /**
     * @param array $previous
     */
    public function setPrevious(array $previous): void
    {
        $this->previous = $previous;
    }

    /**
     * @return string|null
     */
    public function getNote(): ?string
    {
        return $this->note;
    }

    /**
     * @param string|null $note
     */
    public function setNote(?string $note): void
    {
        $this->note = $note;
    }

}
