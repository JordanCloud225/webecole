<?php

namespace App\Entity;

use App\Repository\TarifcarRepository;
use Symfony\Component\Serializer\Annotation\Groups;
use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity(repositoryClass: TarifcarRepository::class)]
class Tarifcar   extends EntityBase
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    #[Groups(["show:liste"])] 
    private ?int $id = null;

    #[ORM\Column(length: 255)]
    #[Groups(["show:liste"])] 
    private ?string $libelle = null;

    #[ORM\Column(nullable: true)]
    #[Groups(["show:liste"])] 
    private ?int $montantinscription = null;

    #[ORM\Column(nullable: true)]
    #[Groups(["show:liste"])] 
    private ?int $tarfiannnuel = null;

    #[ORM\Column(nullable: true)]
    #[Groups(["show:liste"])] 
    private ?int $tariflogement = null;

    #[ORM\ManyToOne(inversedBy: 'tarifcars')]
    private ?Anneescolaire $anneescolaire = null;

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

    public function setLibelle(string $libelle): static
    {
        $this->libelle = $libelle;

        return $this;
    }

    public function getMontantinscription(): ?int
    {
        return $this->montantinscription;
    }

    public function setMontantinscription(?int $montantinscription): static
    {
        $this->montantinscription = $montantinscription;

        return $this;
    }

    public function getTarfiannnuel(): ?int
    {
        return $this->tarfiannnuel;
    }

    public function setTarfiannnuel(?int $tarfiannnuel): static
    {
        $this->tarfiannnuel = $tarfiannnuel;

        return $this;
    }

    public function getTariflogement(): ?int
    {
        return $this->tariflogement;
    }

    public function setTariflogement(?int $tariflogement): static
    {
        $this->tariflogement = $tariflogement;

        return $this;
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
