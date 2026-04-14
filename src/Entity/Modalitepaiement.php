<?php

namespace App\Entity;

use App\Repository\ModalitepaiementRepository;
use Doctrine\DBAL\Types\Types;
use Symfony\Component\Serializer\Annotation\Groups;
use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity(repositoryClass: ModalitepaiementRepository::class)]
class Modalitepaiement  extends EntityBase
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    #[Groups(["show:liste"])]
    private ?int $id = null;

    #[ORM\ManyToOne(inversedBy: 'modalitepaiements')]
    #[Groups(["show:liste"])]
    private ?Etablissement $codetab = null;

    #[ORM\ManyToOne(inversedBy: 'modalitepaiements')]
    #[Groups(["show:liste"])]
    private ?Anneescolaire $anneescolaire = null;

    #[ORM\ManyToOne(inversedBy: 'modalitepaiements')]
    #[Groups(["show:liste"])]
    private ?Etudiant $etudiants = null;

    #[ORM\Column(length: 25)]
    #[Groups(["show:liste"])]
    private ?string $matetud = null;

    #[ORM\Column(length: 255, nullable: true)]
    #[Groups(["show:liste"])]
    private ?string $codeclass = null;

    #[ORM\Column(length: 10, nullable: true)]
     #[Groups(["show:liste"])]
    private ?string $codtranchmois = null;

    #[ORM\Column(type: Types::SMALLINT, nullable: true)]
    #[Groups(["show:liste"])]
    private ?int $Ordremois = null;

    #[ORM\Column(nullable: true)]
    #[Groups(["show:liste"])]
    private ?int $montantranch = null;

    #[ORM\Column(nullable: true)]
    private ?int $siteiua = null;

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getCodetab(): ?Etablissement
    {
        return $this->codetab;
    }

    public function setCodetab(?Etablissement $codetab): static
    {
        $this->codetab = $codetab;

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

    public function getEtudiants(): ?Etudiant
    {
        return $this->etudiants;
    }

    public function setEtudiants(?Etudiant $etudiants): static
    {
        $this->etudiants = $etudiants;

        return $this;
    }

    public function getMatetud(): ?string
    {
        return $this->matetud;
    }

    public function setMatetud(string $matetud): static
    {
        $this->matetud = $matetud;

        return $this;
    }

    public function getCodeclass(): ?string
    {
        return $this->codeclass;
    }

    public function setCodeclass(?string $codeclass): static
    {
        $this->codeclass = $codeclass;

        return $this;
    }

    public function getCodtranchmois(): ?string
    {
        return $this->codtranchmois;
    }

    public function setCodtranchmois(?string $codtranchmois): static
    {
        $this->codtranchmois = $codtranchmois;

        return $this;
    }

    public function getOrdremois(): ?int
    {
        return $this->Ordremois;
    }

    public function setOrdremois(?int $Ordremois): static
    {
        $this->Ordremois = $Ordremois;

        return $this;
    }

    public function getMontantranch(): ?int
    {
        return $this->montantranch;
    }

    public function setMontantranch(?int $montantranch): static
    {
        $this->montantranch = $montantranch;

        return $this;
    }

    public function getSiteiua(): ?int
    {
        return $this->siteiua;
    }

    public function setSiteiua(?int $siteiua): static
    {
        $this->siteiua = $siteiua;

        return $this;
    }
}
