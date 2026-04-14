<?php

namespace App\Entity;

use App\Repository\SiteiuaRepository;
use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\Common\Collections\Collection;
use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity(repositoryClass: SiteiuaRepository::class)]
class Siteiua extends EntityBase
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\Column(length: 255)]
    private ?string $designation = null;

    #[ORM\Column(length: 255, nullable: true)]
    private ?string $adresse = null;

    #[ORM\Column(length: 50, nullable: true)]
    private ?string $telsite = null;

    #[ORM\Column(length: 255, nullable: true)]
    private ?string $emailsite = null;

    #[ORM\Column(length: 70, nullable: true)]
    private ?string $nomdirecteur = null;

    #[ORM\Column(length: 25, nullable: true)]
    private ?string $teldirecteur = null;

    #[ORM\Column(length: 255, nullable: true)]
    private ?string $emaildirecteur = null;

    /**
     * @var Collection<int, User>
     */
    #[ORM\OneToMany(targetEntity: User::class, mappedBy: 'siteiua')]
    private Collection $users;

    public function __construct()
    {
        $this->users = new ArrayCollection();
    }

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getDesignation(): ?string
    {
        return $this->designation;
    }

    public function setDesignation(string $designation): static
    {
        $this->designation = $designation;

        return $this;
    }

    public function getAdresse(): ?string
    {
        return $this->adresse;
    }

    public function setAdresse(?string $adresse): static
    {
        $this->adresse = $adresse;

        return $this;
    }

    public function getTelsite(): ?string
    {
        return $this->telsite;
    }

    public function setTelsite(?string $telsite): static
    {
        $this->telsite = $telsite;

        return $this;
    }

    public function getEmailsite(): ?string
    {
        return $this->emailsite;
    }

    public function setEmailsite(?string $emailsite): static
    {
        $this->emailsite = $emailsite;

        return $this;
    }

    public function getNomdirecteur(): ?string
    {
        return $this->nomdirecteur;
    }

    public function setNomdirecteur(?string $nomdirecteur): static
    {
        $this->nomdirecteur = $nomdirecteur;

        return $this;
    }

    public function getTeldirecteur(): ?string
    {
        return $this->teldirecteur;
    }

    public function setTeldirecteur(?string $teldirecteur): static
    {
        $this->teldirecteur = $teldirecteur;

        return $this;
    }

    public function getEmaildirecteur(): ?string
    {
        return $this->emaildirecteur;
    }

    public function setEmaildirecteur(?string $emaildirecteur): static
    {
        $this->emaildirecteur = $emaildirecteur;

        return $this;
    }

    /**
     * @return Collection<int, User>
     */
    public function getUsers(): Collection
    {
        return $this->users;
    }

    public function addUser(User $user): static
    {
        if (!$this->users->contains($user)) {
            $this->users->add($user);
            $user->setSiteiua($this);
        }

        return $this;
    }

    public function removeUser(User $user): static
    {
        if ($this->users->removeElement($user)) {
            // set the owning side to null (unless already changed)
            if ($user->getSiteiua() === $this) {
                $user->setSiteiua(null);
            }
        }

        return $this;
    }
}
