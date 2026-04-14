<?php

namespace App\Entity;

use App\Repository\CumulimpotRepository;
use Doctrine\DBAL\Types\Types;
use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity(repositoryClass: CumulimpotRepository::class)]
class Cumulimpot
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\Column(type: Types::DECIMAL, precision: 10, scale: 2, nullable: true)]
    private ?string $mtimpot = null;

    #[ORM\Column(type: Types::DECIMAL, precision: 10, scale: 2, nullable: true)]
    private ?string $mtespeceverser = null;

    #[ORM\Column(nullable: true)]
    private ?int $nbreimpot = null;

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

    public function getMtespeceverser(): ?string
    {
        return $this->mtespeceverser;
    }

    public function setMtespeceverser(?string $mtespeceverser): static
    {
        $this->mtespeceverser = $mtespeceverser;

        return $this;
    }

    public function getNbreimpot(): ?int
    {
        return $this->nbreimpot;
    }

    public function setNbreimpot(?int $nbreimpot): static
    {
        $this->nbreimpot = $nbreimpot;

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
