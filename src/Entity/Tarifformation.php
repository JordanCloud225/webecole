<?php

namespace App\Entity;

use App\Repository\TarifformationRepository;
use Symfony\Component\Serializer\Annotation\Groups;
use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity(repositoryClass: TarifformationRepository::class)]
class Tarifformation   extends EntityBase
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    #[Groups(["show:liste"])] 
    private ?int $id = null;

    #[ORM\Column(nullable: true)]
    #[Groups(["show:liste"])] 
    private ?int $tarifeutidantuia = null;

    #[ORM\Column(nullable: true)]
    #[Groups(["show:liste"])] 
    private ?int $tarifeutudiantext = null;

    #[ORM\Column(nullable: true)]
    #[Groups(["show:liste"])] 
    private ?int $tarifprofessionnel = null;

    #[ORM\Column(nullable: true)]
    #[Groups(["show:liste"])] 
    private ?int $tarifentreprise = null;

    #[ORM\Column(length: 255)] 
    #[Groups(["show:liste"])] 
    private ?string $libelle = null;

    #[ORM\ManyToOne(inversedBy: 'tarifformations')]
    private ?Anneescolaire $anneescolaire = null;

    #[ORM\Column]
    private ?int $siteiua = null;

 

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getTarifeutidantuia(): ?int
    {
        return $this->tarifeutidantuia;
    }

    public function setTarifeutidantuia(?int $tarifeutidantuia): static
    {
        $this->tarifeutidantuia = $tarifeutidantuia;

        return $this;
    }

    public function getTarifeutudiantext(): ?int
    {
        return $this->tarifeutudiantext;
    }

    public function setTarifeutudiantext(?int $tarifeutudiantext): static
    {
        $this->tarifeutudiantext = $tarifeutudiantext;

        return $this;
    }

    public function getTarifprofessionnel(): ?int
    {
        return $this->tarifprofessionnel;
    }

    public function setTarifprofessionnel(?int $tarifprofessionnel): static
    {
        $this->tarifprofessionnel = $tarifprofessionnel;

        return $this;
    }

    public function getTarifentreprise(): ?int
    {
        return $this->tarifentreprise;
    }

    public function setTarifentreprise(?int $tarifentreprise): static
    {
        $this->tarifentreprise = $tarifentreprise;

        return $this;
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
