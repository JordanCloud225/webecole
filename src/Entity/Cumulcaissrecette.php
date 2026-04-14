<?php

namespace App\Entity;

use App\Repository\CumulcaissrecetteRepository;
use Doctrine\DBAL\Types\Types;
use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity(repositoryClass: CumulcaissrecetteRepository::class)]
class Cumulcaissrecette
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\Column(type: Types::DECIMAL, precision: 10, scale: 2, nullable: true)]
    private ?string $mtimpot = null;

    #[ORM\Column(type: Types::DECIMAL, precision: 10, scale: 2, nullable: true)]
    private ?string $mtautresch = null;

    #[ORM\Column(type: Types::DECIMAL, precision: 10, scale: 2, nullable: true)]
    private ?string $mtvirementch = null;

    #[ORM\Column(type: Types::DECIMAL, precision: 10, scale: 2, nullable: true)]
    private ?string $mtchequech = null;

    #[ORM\Column(type: Types::DECIMAL, precision: 10, scale: 2, nullable: true)]
    private ?string $mtespecech = null;

    #[ORM\Column(nullable: true)]
    private ?bool $enattente = null;

    #[ORM\Column(nullable: true)]
    private ?int $codcompteclt = null;

    #[ORM\Column(type: Types::DECIMAL, precision: 10, scale: 2, nullable: true)]
    private ?string $montantcaisse = null;

    #[ORM\Column(type: Types::DATE_MUTABLE, nullable: true)]
    private ?\DateTimeInterface $dates = null;

    #[ORM\Column(nullable: true)]
    private ?int $siteiua = null;

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getMtimpot(): ?string
    {
        return $this->mtimpot;
    }

    public function setMtimpot(?string $mtimpot): static
    {
        $this->mtimpot = $mtimpot;

        return $this;
    }

    public function getMtautresch(): ?string
    {
        return $this->mtautresch;
    }

    public function setMtautresch(?string $mtautresch): static
    {
        $this->mtautresch = $mtautresch;

        return $this;
    }

    public function getMtvirementch(): ?string
    {
        return $this->mtvirementch;
    }

    public function setMtvirementch(?string $mtvirementch): static
    {
        $this->mtvirementch = $mtvirementch;

        return $this;
    }

    public function getMtchequech(): ?string
    {
        return $this->mtchequech;
    }

    public function setMtchequech(?string $mtchequech): static
    {
        $this->mtchequech = $mtchequech;

        return $this;
    }

    public function getMtespecech(): ?string
    {
        return $this->mtespecech;
    }

    public function setMtespecech(?string $mtespecech): static
    {
        $this->mtespecech = $mtespecech;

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

    public function getCodcompteclt(): ?int
    {
        return $this->codcompteclt;
    }

    public function setCodcompteclt(?int $codcompteclt): static
    {
        $this->codcompteclt = $codcompteclt;

        return $this;
    }

    public function getMontantcaisse(): ?string
    {
        return $this->montantcaisse;
    }

    public function setMontantcaisse(?string $montantcaisse): static
    {
        $this->montantcaisse = $montantcaisse;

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
