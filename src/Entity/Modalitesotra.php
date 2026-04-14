<?php

namespace App\Entity;

use App\Repository\ModalitesotraRepository;
use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity(repositoryClass: ModalitesotraRepository::class)]
class Modalitesotra
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\Column(length: 255, nullable: true)]
    private ?string $codemodalitesotra = null;

    #[ORM\Column(nullable: true)]
    private ?int $siteiua = null;

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getCodemodalitesotra(): ?string
    {
        return $this->codemodalitesotra;
    }

    public function setCodemodalitesotra(?string $codemodalitesotra): static
    {
        $this->codemodalitesotra = $codemodalitesotra;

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
