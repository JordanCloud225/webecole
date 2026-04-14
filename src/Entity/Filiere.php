<?php

namespace App\Entity;

use App\Repository\FiliereRepository;
use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\Common\Collections\Collection;
use Symfony\Component\Serializer\Annotation\Groups;
use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity(repositoryClass: FiliereRepository::class)]
class Filiere  extends EntityBase
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    #[Groups(["show:liste"])]
    private ?int $id = null;
 
    #[ORM\Column(length: 50)]
    #[Groups(["show:liste"])]
    private ?string $codefiliere = null;

    #[ORM\Column(length: 255)]
    #[Groups(["show:liste"])]
    private ?string $libellefiliere = null;

    #[ORM\Column(length: 15)]
    #[Groups(["show:liste"])]
    private ?string $filiereabrev = null;

    #[ORM\Column(length: 50, nullable: true)]
    #[Groups(["show:liste"])]
    private ?string $classfiliere = null;

    #[ORM\Column(nullable: true)]
    #[Groups(["show:liste"])]
    private ?int $codecompte = null;

    #[ORM\Column(length: 255, nullable: true)]
    #[Groups(["show:liste"])]
    private ?string $libdepartement = null;

    #[ORM\Column(length: 255, nullable: true)]
    #[Groups(["show:liste"])]
    private ?string $faculte = null;

    /**
     * @var Collection<int, Inscription>
     */
    #[ORM\OneToMany(targetEntity: Inscription::class, mappedBy: 'filieres')]
    private Collection $inscriptions;

    /**
     * @var Collection<int, Scolarite>
     */
    #[ORM\OneToMany(targetEntity: Scolarite::class, mappedBy: 'filiere')]
    private Collection $scolarites;

    /**
     * @var Collection<int, Modalitescolarite>
     */
    #[ORM\OneToMany(targetEntity: Modalitescolarite::class, mappedBy: 'filiere')]
    private Collection $modalitescolarites;

    #[ORM\Column]
    private ?int $siteiua = null;

    public function __construct()
    {
        $this->inscriptions = new ArrayCollection();
        $this->scolarites = new ArrayCollection();
        $this->modalitescolarites = new ArrayCollection();
    }

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getCodefiliere(): ?string
    {
        return $this->codefiliere;
    }

    public function setCodefiliere(string $codefiliere): static
    {
        $this->codefiliere = $codefiliere;

        return $this;
    }

    public function getLibellefiliere(): ?string
    {
        return $this->libellefiliere;
    }

    public function setLibellefiliere(string $libellefiliere): static
    {
        $this->libellefiliere = $libellefiliere;

        return $this;
    }

    public function getFiliereabrev(): ?string
    {
        return $this->filiereabrev;
    }

    public function setFiliereabrev(string $filiereabrev): static
    {
        $this->filiereabrev = $filiereabrev;

        return $this;
    }

    public function getClassfiliere(): ?string
    {
        return $this->classfiliere;
    }

    public function setClassfiliere(?string $classfiliere): static
    {
        $this->classfiliere = $classfiliere;

        return $this;
    }

    public function getCodecompte(): ?int
    {
        return $this->codecompte;
    }

    public function setCodecompte(?int $codecompte): static
    {
        $this->codecompte = $codecompte;

        return $this;
    }

    public function getLibdepartement(): ?string
    {
        return $this->libdepartement;
    }

    public function setLibdepartement(?string $libdepartement): static
    {
        $this->libdepartement = $libdepartement;

        return $this;
    }

    public function getFaculte(): ?string
    {
        return $this->faculte;
    }

    public function setFaculte(?string $faculte): static
    {
        $this->faculte = $faculte;

        return $this;
    }

    /**
     * @return Collection<int, Inscription>
     */
    public function getInscriptions(): Collection
    {
        return $this->inscriptions;
    }

    public function addInscription(Inscription $inscription): static
    {
        if (!$this->inscriptions->contains($inscription)) {
            $this->inscriptions->add($inscription);
            $inscription->setFilieres($this);
        }

        return $this;
    }

    public function removeInscription(Inscription $inscription): static
    {
        if ($this->inscriptions->removeElement($inscription)) {
            // set the owning side to null (unless already changed)
            if ($inscription->getFilieres() === $this) {
                $inscription->setFilieres(null);
            }
        }

        return $this;
    }

    /**
     * @return Collection<int, Scolarite>
     */
    public function getScolarites(): Collection
    {
        return $this->scolarites;
    }

    public function addScolarite(Scolarite $scolarite): static
    {
        if (!$this->scolarites->contains($scolarite)) {
            $this->scolarites->add($scolarite);
            $scolarite->setFiliere($this);
        }

        return $this;
    }

    public function removeScolarite(Scolarite $scolarite): static
    {
        if ($this->scolarites->removeElement($scolarite)) {
            // set the owning side to null (unless already changed)
            if ($scolarite->getFiliere() === $this) {
                $scolarite->setFiliere(null);
            }
        }

        return $this;
    }

    /**
     * @return Collection<int, Modalitescolarite>
     */
    public function getModalitescolarites(): Collection
    {
        return $this->modalitescolarites;
    }

    public function addModalitescolarite(Modalitescolarite $modalitescolarite): static
    {
        if (!$this->modalitescolarites->contains($modalitescolarite)) {
            $this->modalitescolarites->add($modalitescolarite);
            $modalitescolarite->setFiliere($this);
        }

        return $this;
    }

    public function removeModalitescolarite(Modalitescolarite $modalitescolarite): static
    {
        if ($this->modalitescolarites->removeElement($modalitescolarite)) {
            // set the owning side to null (unless already changed)
            if ($modalitescolarite->getFiliere() === $this) {
                $modalitescolarite->setFiliere(null);
            }
        }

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
