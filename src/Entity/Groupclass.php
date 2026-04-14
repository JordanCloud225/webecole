<?php

namespace App\Entity;

use App\Repository\GroupclassRepository;
use Doctrine\ORM\Mapping as ORM;
use Symfony\Component\Serializer\Annotation\Groups;


#[ORM\Entity(repositoryClass: GroupclassRepository::class)]
class Groupclass  extends EntityBase
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    #[Groups(["show:liste"])]
    private ?int $id = null;

    #[ORM\Column(length: 70)]
    #[Groups(["show:liste"])]
    private ?string $codegrclass = null;

    #[ORM\Column(length: 4, nullable: true)]
    #[Groups(["show:liste"])]
    private ?string $codecompte = null;

    #[ORM\Column(length: 20, nullable: true)]
    #[Groups(["show:liste"])]
    private ?string $codgrclassabr = null;

    #[ORM\Column]
    private ?int $siteiua = null;

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getCodegrclass(): ?string
    {
        return $this->codegrclass;
    }

    public function setCodegrclass(string $codegrclass): static
    {
        $this->codegrclass = $codegrclass;

        return $this;
    }

    public function getCodecompte(): ?string
    {
        return $this->codecompte;
    }

    public function setCodecompte(?string $codecompte): static
    {
        $this->codecompte = $codecompte;

        return $this;
    }

    public function getCodgrclassabr(): ?string
    {
        return $this->codgrclassabr;
    }

    public function setCodgrclassabr(?string $codgrclassabr): static
    {
        $this->codgrclassabr = $codgrclassabr;

        return $this;
    }

    public function getSiteiua(): ?int
    {
        return $this->siteiua;
    }

    public function setSiteiua(int $siteiua): static
    {
        $this->siteiua = $siteiua;

        return $this;
    }
}
