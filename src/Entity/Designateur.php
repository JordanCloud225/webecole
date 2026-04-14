<?php

namespace App\Entity;

use App\Repository\DesignateurRepository;
use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\Common\Collections\Collection;
use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity(repositoryClass: DesignateurRepository::class)]
class Designateur
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\Column(length: 255, nullable: true)]
    private ?string $nomdesignateur = null;

    /**
     * @var Collection<int, contrat>
     */
    #[ORM\ManyToMany(targetEntity: contrat::class, inversedBy: 'designateurs')]
    private Collection $contrat;

    #[ORM\Column(nullable: true)]
    private ?int $siteiua = null;

    public function __construct()
    {
        $this->contrat = new ArrayCollection();
    }

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getNomdesignateur(): ?string
    {
        return $this->nomdesignateur;
    }

    public function setNomdesignateur(?string $nomdesignateur): static
    {
        $this->nomdesignateur = $nomdesignateur;

        return $this;
    }

    /**
     * @return Collection<int, contrat>
     */
    public function getContrat(): Collection
    {
        return $this->contrat;
    }

    public function addContrat(contrat $contrat): static
    {
        if (!$this->contrat->contains($contrat)) {
            $this->contrat->add($contrat);
        }

        return $this;
    }

    public function removeContrat(contrat $contrat): static
    {
        $this->contrat->removeElement($contrat);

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
