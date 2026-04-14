<?php

namespace App\Entity;

use App\Repository\CompteurattestationRepository;
use Doctrine\DBAL\Types\Types;
use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity(repositoryClass: CompteurattestationRepository::class)]
class Compteurattestation extends EntityBase
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\Column(length: 255, nullable: true)]
    private ?string $codAnnscol = null;

    #[ORM\Column(length: 255, nullable: true)]
    private ?string $matetud = null;

    #[ORM\Column(type: Types::DATE_MUTABLE, nullable: true)]
    private ?\DateTimeInterface $datecptatt = null;

    #[ORM\Column(type: Types::TIME_MUTABLE, nullable: true)]
    private ?\DateTimeInterface $heure = null;

    #[ORM\Column(length: 255, nullable: true)]
    private ?string $nometud = null;

    #[ORM\Column(length: 255, nullable: true)]
    private ?string $prenetud = null;

    #[ORM\Column(length: 255, nullable: true)]
    private ?string $codclass = null;

    #[ORM\Column(nullable: true)]
    private ?bool $compteurfrequent = null;

    #[ORM\Column(nullable: true)]
    private ?bool $compteurinscript = null;

    #[ORM\Column(nullable: true)]
    private ?int $siteiua = null;

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getCodAnnscol(): ?string
    {
        return $this->codAnnscol;
    }

    public function setCodAnnscol(?string $codAnnscol): static
    {
        $this->codAnnscol = $codAnnscol;

        return $this;
    }

    public function getMatetud(): ?string
    {
        return $this->matetud;
    }

    public function setMatetud(?string $matetud): static
    {
        $this->matetud = $matetud;

        return $this;
    }

    public function getDatecptatt(): ?\DateTimeInterface
    {
        return $this->datecptatt;
    }

    public function setDatecptatt(?\DateTimeInterface $datecptatt): static
    {
        $this->datecptatt = $datecptatt;

        return $this;
    }

    public function getHeure(): ?\DateTimeInterface
    {
        return $this->heure;
    }

    public function setHeure(?\DateTimeInterface $heure): static
    {
        $this->heure = $heure;

        return $this;
    }

    public function getNometud(): ?string
    {
        return $this->nometud;
    }

    public function setNometud(?string $nometud): static
    {
        $this->nometud = $nometud;

        return $this;
    }

    public function getPrenetud(): ?string
    {
        return $this->prenetud;
    }

    public function setPrenetud(?string $prenetud): static
    {
        $this->prenetud = $prenetud;

        return $this;
    }

    public function getCodclass(): ?string
    {
        return $this->codclass;
    }

    public function setCodclass(?string $codclass): static
    {
        $this->codclass = $codclass;

        return $this;
    }

    public function isCompteurfrequent(): ?bool
    {
        return $this->compteurfrequent;
    }

    public function setCompteurfrequent(?bool $compteurfrequent): static
    {
        $this->compteurfrequent = $compteurfrequent;

        return $this;
    }

    public function isCompteurinscript(): ?bool
    {
        return $this->compteurinscript;
    }

    public function setCompteurinscript(?bool $compteurinscript): static
    {
        $this->compteurinscript = $compteurinscript;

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
