<?php

namespace App\Domain\Entity;

use App\Repository\UsersRepository;
use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\Common\Collections\Collection;
use Doctrine\ORM\Mapping as ORM;
use Symfony\Bridge\Doctrine\Validator\Constraints\UniqueEntity;
use Symfony\Component\Security\Core\User\PasswordAuthenticatedUserInterface;
use Symfony\Component\Security\Core\User\UserInterface;

#[ORM\Entity(repositoryClass: UsersRepository::class)]
#[ORM\Table(name: 'users')]
#[UniqueEntity(fields: ['email'], message: 'There is already an account with this email')]
class Users implements UserInterface, PasswordAuthenticatedUserInterface
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\Column(length: 180, unique: true)]
    private ?string $email = null;

    #[ORM\Column(length: 180, unique: true)]
    private ?string $name = null;

    #[ORM\Column]
    private ?string $password = null;

    #[ORM\Column(type: 'json')]
    private array $roles = [];

//    #[ORM\OneToMany(targetEntity: 'App\Domain\Entity\UserTasks', mappedBy: 'user')]
//    private Collection $tasks;

    public function __construct()
    {
//        $this->tasks = new ArrayCollection();
    }

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getEmail(): ?string
    {
        return $this->email;
    }

    public function setEmail(string $email): static
    {
        $this->email = $email;
        return $this;
    }

    public function getName(): ?string
    {
        return $this->name;
    }

    public function setName(?string $name): void
    {
        $this->name = $name;
    }

    public function getUserIdentifier(): string
    {
        return (string) $this->email;
    }

    public function getPassword(): string
    {
        return $this->password;
    }

    public function setPassword(string $password): static
    {
        $this->password = $password;
        return $this;
    }

    public function eraseCredentials(): void
    {
        // Jeśli przechowujesz dane tymczasowe (np. plainPassword), wyczyść je tutaj
    }

    public function getRoles(): array
    {
        // gwarantujemy przynajmniej jedną rolę
        $roles = $this->roles;
        $roles[] = 'ROLE_USER';
        return array_unique($roles);
    }

    public function setRoles(array $roles): static
    {
        $this->roles = $roles;
        return $this;
    }

//    /**
//     * @return Collection<int, UserTasks>
//     */
//    public function getTasks(): Collection
//    {
//        return $this->tasks;
//    }
//
//    public function addTask(UserTasks $task): static
//    {
//        if (!$this->tasks->contains($task)) {
//            $this->tasks->add($task);
//            $task->setUser($this);
//        }
//
//        return $this;
//    }

//    public function removeTask(UserTasks $task): static
//    {
//        if ($this->tasks->removeElement($task)) {
//            // set the owning side to null (unless already changed)
//            if ($task->getUser() === $this) {
//                $task->setUser(null);
//            }
//        }
//
//        return $this;
//    }
}
