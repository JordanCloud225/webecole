<?php

namespace App\Entity;

use App\Repository\TrajetRepository;
use Doctrine\ORM\Mapping as ORM;
use Symfony\Component\Serializer\Annotation\Groups;

#[ORM\Entity(repositoryClass: TrajetRepository::class)]
class Trajet extends EntityBase 
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    #[Groups(["show:liste"])]
    private ?int $id = null;

    #[ORM\Column(length: 255, nullable: true)]
    #[Groups(["show:liste"])]
    private ?string $libelle = null;

    #[ORM\Column(length: 255, nullable: true)]
    #[Groups(["show:liste"])]
    private ?string $numerotrajet = null;

    #[ORM\ManyToOne(inversedBy: 'trajets')]
    private ?Lignecar $lignecar = null;

    #[ORM\Column(nullable: true)]
    private ?int $numerodetrajet = null;

    #[ORM\Column(length: 255, nullable: true)]
    private ?string $trajet = null;

    #[ORM\Column]
    private ?int $siteiua = null;

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getLibelle(): ?string
    {
        return $this->libelle;
    }

    public function setLibelle(?string $libelle): static
    {
        $this->libelle = $libelle;

        return $this;
    }

    public function getNumerotrajet(): ?string
    {
        return $this->numerotrajet;
    }

    public function setNumerotrajet(?string $numerotrajet): static
    {
        $this->numerotrajet = $numerotrajet;

        return $this;
    }

    public function getLignecar(): ?Lignecar
    {
        return $this->lignecar;
    }

    public function setLignecar(?Lignecar $lignecar): static
    {
        $this->lignecar = $lignecar;

        return $this;
    }

    public function getNumerodetrajet(): ?int
    {
        return $this->numerodetrajet;
    }

    public function setNumerodetrajet(?int $numerodetrajet): static
    {
        $this->numerodetrajet = $numerodetrajet;

        return $this;
    }

    public function getTrajet(): ?string
    {
        return $this->trajet;
    }

    public function setTrajet(?string $trajet): static
    {
        $this->trajet = $trajet;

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
