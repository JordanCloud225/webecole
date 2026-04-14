<?php

namespace App\Entity;

use App\Repository\ModalitescolariteRepository;
use Doctrine\ORM\Mapping as ORM;
use Symfony\Component\Serializer\Annotation\Groups;

#[ORM\Entity(repositoryClass: ModalitescolariteRepository::class)]
class Modalitescolarite  extends EntityBase
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    #[Groups(["show:liste"])]
    private ?int $id = null;

    #[ORM\ManyToOne(inversedBy: 'modalitescolarites')]
    private ?Anneescolaire $anneescolaire = null;

    #[ORM\ManyToOne(inversedBy: 'modalitescolarites')]
    private ?Niveau $niveau = null;

    #[ORM\ManyToOne(inversedBy: 'modalitescolarites')]
    private ?Filiere $filiere = null;

    #[ORM\Column(nullable: true)]
    #[Groups(["show:liste"])]
    private ?int $versement1 = null;

    #[ORM\Column(nullable: true)]
    #[Groups(["show:liste"])]
    private ?int $versement2 = null;

    #[ORM\Column(nullable: true)]
    #[Groups(["show:liste"])]
    private ?int $versement3 = null;

    #[ORM\Column(nullable: true)]
    #[Groups(["show:liste"])]
    private ?int $versement4 = null;

    #[ORM\Column(nullable: true)]
    #[Groups(["show:liste"])]
    private ?int $versement5 = null;

    #[ORM\Column(nullable: true)]
    #[Groups(["show:liste"])]
    private ?int $versementtotal = null;

    #[ORM\Column]
    private ?int $siteiua = null;

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getAnneescolaire(): ?Anneescolaire
    {
        return $this->anneescolaire;
    }

    public function setAnneescolaire(?Anneescolaire $anneescolaire): static
    {
        $this->anneescolaire = $anneescolaire;

        return $this;
    }

    public function getNiveau(): ?Niveau
    {
        return $this->niveau;
    }

    public function setNiveau(?Niveau $niveau): static
    {
        $this->niveau = $niveau;

        return $this;
    }

    public function getFiliere(): ?Filiere
    {
        return $this->filiere;
    }

    public function setFiliere(?Filiere $filiere): static
    {
        $this->filiere = $filiere;

        return $this;
    }

    public function getVersement1(): ?int
    {
        return $this->versement1;
    }

    public function setVersement1(?int $versement1): static
    {
        $this->versement1 = $versement1;

        return $this;
    }

    public function getVersement2(): ?int
    {
        return $this->versement2;
    }

    public function setVersement2(?int $versement2): static
    {
        $this->versement2 = $versement2;

        return $this;
    }

    public function getVersement3(): ?int
    {
        return $this->versement3;
    }

    public function setVersement3(?int $versement3): static
    {
        $this->versement3 = $versement3;

        return $this;
    }

    public function getVersement4(): ?int
    {
        return $this->versement4;
    }

    public function setVersement4(?int $versement4): static
    {
        $this->versement4 = $versement4;

        return $this;
    }

    public function getVersement5(): ?int
    {
        return $this->versement5;
    }

    public function setVersement5(?int $versement5): static
    {
        $this->versement5 = $versement5;

        return $this;
    }

    public function getVersementtotal(): ?int
    {
        return $this->versementtotal;
    }

    public function setVersementtotal(?int $versementtotal): static
    {
        $this->versementtotal = $versementtotal;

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
