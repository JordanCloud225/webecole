<?php

namespace App\Entity;

use App\Repository\ConducteurRepository;
use Doctrine\ORM\Mapping as ORM;
use Symfony\Component\Serializer\Annotation\Groups;

#[ORM\Entity(repositoryClass: ConducteurRepository::class)]
class Conducteur  extends EntityBase
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    #[Groups(["show:liste"])]
    private ?int $id = null;

    #[ORM\ManyToOne(inversedBy: 'conducteurs')]
    private ?Anneescolaire $anneescolaire = null;

    #[ORM\Column(length: 20, nullable: true)]
    #[Groups(["show:liste"])]
    private ?string $matconduit = null;

    #[ORM\Column(length: 50, nullable: true)]
    #[Groups(["show:liste"])]
    private ?string $nomconduct = null;

    #[ORM\Column(length: 100, nullable: true)]
    #[Groups(["show:liste"])]
    private ?string $prenomconduct = null;

    #[ORM\Column(length: 12, nullable: true)]
    #[Groups(["show:liste"])]
    private ?string $telconduct = null;

    #[ORM\Column(length: 25, nullable: true)]
    #[Groups(["show:liste"])]
    private ?string $marquevehic = null;

    #[ORM\Column(length: 15, nullable: true)]
    #[Groups(["show:liste"])]
    private ?string $immatrivehi = null;

    #[ORM\Column(length: 255, nullable: true)]
    #[Groups(["show:liste"])]
    private ?string $lignecar = null;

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

    public function getMatconduit(): ?string
    {
        return $this->matconduit;
    }

    public function setMatconduit(?string $matconduit): static
    {
        $this->matconduit = $matconduit;

        return $this;
    }

    public function getNomconduct(): ?string
    {
        return $this->nomconduct;
    }

    public function setNomconduct(?string $nomconduct): static
    {
        $this->nomconduct = $nomconduct;

        return $this;
    }

    public function getPrenomconduct(): ?string
    {
        return $this->prenomconduct;
    }

    public function setPrenomconduct(?string $prenomconduct): static
    {
        $this->prenomconduct = $prenomconduct;

        return $this;
    }

    public function getTelconduct(): ?string
    {
        return $this->telconduct;
    }

    public function setTelconduct(?string $telconduct): static
    {
        $this->telconduct = $telconduct;

        return $this;
    }

    public function getMarquevehic(): ?string
    {
        return $this->marquevehic;
    }

    public function setMarquevehic(?string $marquevehic): static
    {
        $this->marquevehic = $marquevehic;

        return $this;
    }

    public function getImmatrivehi(): ?string
    {
        return $this->immatrivehi;
    }

    public function setImmatrivehi(?string $immatrivehi): static
    {
        $this->immatrivehi = $immatrivehi;

        return $this;
    }

    public function getLignecar(): ?string
    {
        return $this->lignecar;
    }

    public function setLignecar(?string $lignecar): static
    {
        $this->lignecar = $lignecar;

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
