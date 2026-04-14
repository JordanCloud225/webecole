<?php

namespace App\Entity;

use App\Repository\PaiecumulparcoursRepository;
use Doctrine\DBAL\Types\Types;
use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity(repositoryClass: PaiecumulparcoursRepository::class)]
class Paiecumulparcours
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\Column(length: 255, nullable: true)]
    private ?string $codanneescolaire = null;

    #[ORM\Column(length: 255, nullable: true)]
    private ?string $matetud = null;

    #[ORM\Column(type: Types::DECIMAL, precision: 10, scale: 2, nullable: true)]
    private ?string $montantverse = null;

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getCodanneescolaire(): ?string
    {
        return $this->codanneescolaire;
    }

    public function setCodanneescolaire(?string $codanneescolaire): static
    {
        $this->codanneescolaire = $codanneescolaire;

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

    public function getMontantverse(): ?string
    {
        return $this->montantverse;
    }

    public function setMontantverse(?string $montantverse): static
    {
        $this->montantverse = $montantverse;

        return $this;
    }
}
