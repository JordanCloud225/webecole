<?php

namespace App\Entity;

use App\Repository\ModaliteRepository;
use Doctrine\DBAL\Types\Types;
use Symfony\Component\Serializer\Annotation\Groups;
use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity(repositoryClass: ModaliteRepository::class)]
class Modalite  extends EntityBase
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    #[Groups(["show:liste"])]
    private ?int $id = null;

    #[ORM\Column(length: 11)]
    #[Groups(["show:liste"])]
    private ?string $codemodalite = null;

    #[ORM\Column(type: Types::DATE_MUTABLE, nullable: true)]
    #[Groups(["show:liste"])]
    private ?\DateTimeInterface $periodedebut = null;

    #[ORM\Column(type: Types::DATE_MUTABLE, nullable: true)]
    #[Groups(["show:liste"])]
    private ?\DateTimeInterface $periodefin = null;

    #[ORM\Column]
    private ?int $siteiua = null;

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getCodemodalite(): ?string
    {
        return $this->codemodalite;
    }

    public function setCodemodalite(string $codemodalite): static
    {
        $this->codemodalite = $codemodalite;

        return $this;
    }

    public function getPeriodedebut(): ?\DateTimeInterface
    {
        return $this->periodedebut;
    }

    public function setPeriodedebut(?\DateTimeInterface $periodedebut): static
    {
        $this->periodedebut = $periodedebut;

        return $this;
    }

    public function getPeriodefin(): ?\DateTimeInterface
    {
        return $this->periodefin;
    }

    public function setPeriodefin(?\DateTimeInterface $periodefin): static
    {
        $this->periodefin = $periodefin;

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
