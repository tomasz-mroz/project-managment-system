<?php


namespace App\Application\CQRS\Command;


use Symfony\Component\Validator\Constraints as Assert;

class Email
{
    /**
     * @var string|null
     * @Assert\NotBlank(message="any.not_blank")
     */
    private ?string $uuid = null;

    /**
     * @var string|null
     * @Assert\NotBlank(message="any.not_blank")
     * @Assert\Email(message="Podany adres email jest nieprawidłowy")
     */
    private ?string $email = null;

    /**
     * @var string|null
     */
    private ?string $name = null;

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
     * @return string|null
     */
    public function getEmail(): ?string
    {
        return $this->email;
    }

    /**
     * @param string|null $email
     */
    public function setEmail(?string $email): void
    {
        $this->email = $email;
    }

    /**
     * @return string|null
     */
    public function getName(): ?string
    {
        return $this->name;
    }

    /**
     * @param string|null $name
     */
    public function setName(?string $name): void
    {
        $this->name = $name;
    }

}
