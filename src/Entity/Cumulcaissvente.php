<?php

namespace App\Entity;

use App\Repository\CumulcaissventeRepository;
use Doctrine\DBAL\Types\Types;
use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity(repositoryClass: CumulcaissventeRepository::class)]
class Cumulcaissvente
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\Column(type: Types::DECIMAL, precision: 10, scale: 2, nullable: true)]
    private ?string $mtclient = null;

    #[ORM\Column(nullable: true)]
    private ?bool $enattente = null;

    #[ORM\Column(nullable: true)]
    private ?int $codecompteclt = null;

    #[ORM\Column(type: Types::DECIMAL, precision: 10, scale: 2, nullable: true)]
    private ?string $montant = null;

    #[ORM\Column(type: Types::DECIMAL, precision: 10, scale: 2, nullable: true)]
    private ?string $montantscolarite = null;

    #[ORM\Column(type: Types::DECIMAL, precision: 10, scale: 2, nullable: true)]
    private ?string $montantinscript = null;

    #[ORM\Column(type: Types::DATE_MUTABLE, nullable: true)]
    private ?\DateTimeInterface $dates = null;

    #[ORM\Column(length: 255, nullable: true)]
    private ?string $matetud = null;

    #[ORM\Column(nullable: true)]
    private ?int $siteiua = null;

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getMtclient(): ?string
    {
        return $this->mtclient;
    }

    public function setMtclient(?string $mtclient): static
    {
        $this->mtclient = $mtclient;

        return $this;
    }

    public function isEnattente(): ?bool
    {
        return $this->enattente;
    }

    public function setEnattente(?bool $enattente): static
    {
        $this->enattente = $enattente;

        return $this;
    }

    public function getCodecompteclt(): ?int
    {
        return $this->codecompteclt;
    }

    public function setCodecompteclt(?int $codecompteclt): static
    {
        $this->codecompteclt = $codecompteclt;

        return $this;
    }

    public function getMontant(): ?string
    {
        return $this->montant;
    }

    public function setMontant(?string $montant): static
    {
        $this->montant = $montant;

        return $this;
    }

    public function getMontantscolarite(): ?string
    {
        return $this->montantscolarite;
    }

    public function setMontantscolarite(?string $montantscolarite): static
    {
        $this->montantscolarite = $montantscolarite;

        return $this;
    }

    public function getMontantinscript(): ?string
    {
        return $this->montantinscript;
    }

    public function setMontantinscript(?string $montantinscript): static
    {
        $this->montantinscript = $montantinscript;

        return $this;
    }

    public function getDates(): ?\DateTimeInterface
    {
        return $this->dates;
    }

    public function setDates(?\DateTimeInterface $dates): static
    {
        $this->dates = $dates;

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
