<?php

namespace App\Entity;

use App\Repository\ScolariteRepository;
use Doctrine\ORM\Mapping as ORM;
use Symfony\Component\Serializer\Annotation\Groups;

#[ORM\Entity(repositoryClass: ScolariteRepository::class)]
class Scolarite extends EntityBase
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    #[Groups(["show:liste"])]
    private ?int $id = null;

    #[ORM\Column(nullable: true)]
    #[Groups(["show:liste"])]
    private ?int $fraisinscription1 = null;

    #[ORM\Column(nullable: true)]
    #[Groups(["show:liste"])]
    private ?int $fraisinscription2 = null;

    #[ORM\Column(nullable: true)]
    #[Groups(["show:liste"])]
    private ?int $scolarite1 = null;

    #[ORM\Column(nullable: true)]
    #[Groups(["show:liste"])]
    private ?int $scolarite2 = null;

    #[ORM\Column(nullable: true)]
    #[Groups(["show:liste"])]
    private ?int $scolarite3 = null;

    #[ORM\Column(nullable: true)]
    #[Groups(["show:liste"])]
    private ?int $scolarite4 = null;

    #[ORM\Column(nullable: true)]
    #[Groups(["show:liste"])]
    private ?int $scolarite5 = null;

    #[ORM\Column(nullable: true)]
    #[Groups(["show:liste"])]
    private ?int $scolarite6 = null;

    #[ORM\Column(nullable: true)]
    #[Groups(["show:liste"])]
    private ?int $scolarite7 = null;

    #[ORM\Column(nullable: true)]
    #[Groups(["show:liste"])]
    private ?int $scolarite8 = null;

    #[ORM\Column(nullable: true)]
    #[Groups(["show:liste"])]
    private ?int $fraisdivers = null;

    #[ORM\Column(nullable: true)]
    #[Groups(["show:liste"])]
    private ?int $scolarite = null;

    #[ORM\Column(nullable: true)]
    #[Groups(["show:liste"])]
    private ?int $fraisinscription = null;

    #[ORM\Column(length: 50, nullable: true)]
    #[Groups(["show:liste"])]
    private ?string $cycle = null;

    #[ORM\ManyToOne(inversedBy: 'scolarites')]
    #[Groups(["show:liste"])]
    private ?Anneescolaire $anneescolaire = null;

    #[ORM\ManyToOne(inversedBy: 'scolarites')]
    #[Groups(["show:liste"])]
    private ?Filiere $filiere = null;

    #[ORM\ManyToOne(inversedBy: 'scolarites')]
    #[Groups(["show:liste"])]
    private ?Niveau $codeniveau = null;

    #[ORM\Column]
    private ?int $siteiua = null;

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getFraisinscription1(): ?int
    {
        return $this->fraisinscription1;
    }

    public function setFraisinscription1(?int $fraisinscription1): static
    {
        $this->fraisinscription1 = $fraisinscription1;

        return $this;
    }

    public function getFraisinscription2(): ?int
    {
        return $this->fraisinscription2;
    }

    public function setFraisinscription2(?int $fraisinscription2): static
    {
        $this->fraisinscription2 = $fraisinscription2;

        return $this;
    }

    public function getScolarite1(): ?int
    {
        return $this->scolarite1;
    }

    public function setScolarite1(?int $scolarite1): static
    {
        $this->scolarite1 = $scolarite1;

        return $this;
    }

    public function getScolarite2(): ?int
    {
        return $this->scolarite2;
    }

    public function setScolarite2(?int $scolarite2): static
    {
        $this->scolarite2 = $scolarite2;

        return $this;
    }

    public function getScolarite3(): ?int
    {
        return $this->scolarite3;
    }

    public function setScolarite3(?int $scolarite3): static
    {
        $this->scolarite3 = $scolarite3;

        return $this;
    }

    public function getScolarite4(): ?int
    {
        return $this->scolarite4;
    }

    public function setScolarite4(?int $scolarite4): static
    {
        $this->scolarite4 = $scolarite4;

        return $this;
    }

    public function getScolarite5(): ?int
    {
        return $this->scolarite5;
    }

    public function setScolarite5(?int $scolarite5): static
    {
        $this->scolarite5 = $scolarite5;

        return $this;
    }

    public function getScolarite6(): ?int
    {
        return $this->scolarite6;
    }

    public function setScolarite6(?int $scolarite6): static
    {
        $this->scolarite6 = $scolarite6;

        return $this;
    }

    public function getScolarite7(): ?int
    {
        return $this->scolarite7;
    }

    public function setScolarite7(?int $scolarite7): static
    {
        $this->scolarite7 = $scolarite7;

        return $this;
    }

    public function getScolarite8(): ?int
    {
        return $this->scolarite8;
    }

    public function setScolarite8(?int $scolarite8): static
    {
        $this->scolarite8 = $scolarite8;

        return $this;
    }

    public function getFraisdivers(): ?int
    {
        return $this->fraisdivers;
    }

    public function setFraisdivers(?int $fraisdivers): static
    {
        $this->fraisdivers = $fraisdivers;

        return $this;
    }

    public function getScolarite(): ?int
    {
        return $this->scolarite;
    }

    public function setScolarite(?int $scolarite): static
    {
        $this->scolarite = $scolarite;

        return $this;
    }

    public function getFraisinscription(): ?int
    {
        return $this->fraisinscription;
    }

    public function setFraisinscription(?int $fraisinscription): static
    {
        $this->fraisinscription = $fraisinscription;

        return $this;
    }

    public function getCycle(): ?string
    {
        return $this->cycle;
    }

    public function setCycle(?string $cycle): static
    {
        $this->cycle = $cycle;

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

    public function getFiliere(): ?Filiere
    {
        return $this->filiere;
    }

    public function setFiliere(?Filiere $filiere): static
    {
        $this->filiere = $filiere;

        return $this;
    }

    public function getCodeniveau(): ?Niveau
    {
        return $this->codeniveau;
    }

    public function setCodeniveau(?Niveau $codeniveau): static
    {
        $this->codeniveau = $codeniveau;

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
