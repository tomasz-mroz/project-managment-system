// <?php

// namespace App\Domain\Entity;

// use DateTime;
// use Doctrine\ORM\Mapping as ORM;
// use JMS\Serializer\Annotation as Serializer;

// /**
//  * @ORM\Entity()
//  * @ORM\Table(name="notification")
//  */
// class Notification
// {

//     const CACHE_PREFIX = 'notifications_not_read_count:';//userId

//     /**
//      * @var string|null
//      * @ORM\Column(type="string")
//      * @ORM\Id()
//      */
//     private ?string $uuid;

//     /**
//      * @var string
//      * @ORM\Column(type="string")
//      */
//     private string $content;

//     /**
//      * @var string|null
//      * @ORM\Column(type="string", nullable=true)
//      * @Serializer\Exclude()
//      */
//     private ?string $fileLocation = null;

//     /**
//      * @var string|null
//      * @ORM\Column(type="string", nullable=true)
//      */
//     private ?string $fileName = null;

//     /**
//      * @var DateTime
//      * @ORM\Column(type="datetime")
//      */
//     private DateTime $createdAt;

//     /**
//      * @var User
//      * @ORM\ManyToOne(targetEntity="App\Domain\Entity\User")
//      * @ORM\JoinColumn(name="user_id", referencedColumnName="uuid")
//      */
//     private User $user;

//     /**
//      * @var bool
//      * @ORM\Column(type="boolean", name="`read`")
//      */
//     private bool $read = false;

//     /**
//      * @var DateTime|null
//      * @ORM\Column(type="datetime", nullable=true)
//      */
//     private ?DateTime $readAt = null;

//     /**
//      * @var array|null
//      * @ORM\Column(type="json")
//      */
//     private ?array $linkOption = [];

//     /**
//      * @var string|null
//      * @ORM\Column(type="string", nullable=true)
//      */
//     private ?string $linkValue = null;

//     public function __construct()
//     {
//         $this->createdAt = new DateTime();
//     }

//     /**
//      * @return string|null
//      */
//     public function getUuid(): ?string
//     {
//         return $this->uuid;
//     }

//     /**
//      * @param string|null $uuid
//      */
//     public function setUuid(?string $uuid): void
//     {
//         $this->uuid = $uuid;
//     }

//     /**
//      * @return string
//      */
//     public function getContent(): string
//     {
//         return $this->content;
//     }

//     /**
//      * @param string $content
//      */
//     public function setContent(string $content): void
//     {
//         $this->content = $content;
//     }

//     /**
//      * @return string|null
//      */
//     public function getFileLocation(): ?string
//     {
//         return $this->fileLocation;
//     }

//     /**
//      * @param string|null $fileLocation
//      */
//     public function setFileLocation(?string $fileLocation): void
//     {
//         $this->fileLocation = $fileLocation;
//     }

//     /**
//      * @return string|null
//      */
//     public function getFileName(): ?string
//     {
//         return $this->fileName;
//     }

//     /**
//      * @param string|null $fileName
//      */
//     public function setFileName(?string $fileName): void
//     {
//         $this->fileName = $fileName;
//     }

//     /**
//      * @return DateTime
//      */
//     public function getCreatedAt(): DateTime
//     {
//         return $this->createdAt;
//     }

//     /**
//      * @param DateTime $createdAt
//      */
//     public function setCreatedAt(DateTime $createdAt): void
//     {
//         $this->createdAt = $createdAt;
//     }

//     /**
//      * @return User
//      */
//     public function getUser(): User
//     {
//         return $this->user;
//     }

//     /**
//      * @param User $user
//      */
//     public function setUser(User $user): void
//     {
//         $this->user = $user;
//     }

//     /**
//      * @return bool
//      */
//     public function isRead(): bool
//     {
//         return $this->read;
//     }

//     /**
//      * @param bool $read
//      */
//     public function setRead(bool $read): void
//     {
//         $this->read = $read;
//     }

//     /**
//      * @return DateTime|null
//      */
//     public function getReadAt(): ?DateTime
//     {
//         return $this->readAt;
//     }

//     /**
//      * @param DateTime|null $readAt
//      */
//     public function setReadAt(?DateTime $readAt): void
//     {
//         $this->readAt = $readAt;
//     }
//     public function getLinkValue(): ?string
//     {
//         return $this->linkValue;
//     }

//     public function setLinkValue(?string $linkValue): void
//     {
//         $this->linkValue = $linkValue;
//     }

//     public function getLinkOption(): ?array
//     {
//         return $this->linkOption;
//     }

//     public function setLinkOption(?array $linkOption): void
//     {
//         $this->linkOption = $linkOption;
//     }
// }
