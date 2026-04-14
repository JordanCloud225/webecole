<?php

namespace App\Entity;

use App\Repository\PaiecumulRepository;
use Doctrine\DBAL\Types\Types;
use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity(repositoryClass: PaiecumulRepository::class)]
class Paiecumul
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\Column(length: 255, nullable: true)]
    private ?string $codannscol = null;

    #[ORM\Column(length: 255, nullable: true)]
    private ?string $matetud = null;

    #[ORM\Column(type: Types::DECIMAL, precision: 10, scale: 2, nullable: true)]
    private ?string $montantverse = null;

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getCodannscol(): ?string
    {
        return $this->codannscol;
    }

    public function setCodannscol(?string $codannscol): static
    {
        $this->codannscol = $codannscol;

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
