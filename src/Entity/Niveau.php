<?php

namespace App\Entity;

use App\Repository\NiveauRepository;
use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\Common\Collections\Collection;
use Doctrine\ORM\Mapping as ORM;
use Symfony\Component\Serializer\Annotation\Groups;
//use Symfony\Component\Serializer\Annotation\MaxDepth;
#[ORM\Entity(repositoryClass: NiveauRepository::class)]
class Niveau extends EntityBase
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    #[Groups(["show:liste"])]
    private ?int $id = null;

    #[ORM\Column(length: 25)]
    #[Groups(["show:liste"])]
    private ?string $libelleniveau = null;

    /**
     * @var Collection<int, Contrat>
     */
    #[ORM\OneToMany(targetEntity: Contrat::class, mappedBy: 'niveaus')]
    private Collection $contrats;

    /**
     * @var Collection<int, Inscription>
     */
    #[ORM\OneToMany(targetEntity: Inscription::class, mappedBy: 'niveaus')]
    private Collection $inscriptions;

    /**
     * @var Collection<int, Modalitescolarite>
     */
    #[ORM\OneToMany(targetEntity: Modalitescolarite::class, mappedBy: 'niveau')]
    private Collection $modalitescolarites;

    #[ORM\Column]
    private ?int $siteiua = null;

    public function __construct()
    {
        $this->contrats = new ArrayCollection();
        $this->inscriptions = new ArrayCollection();
        $this->modalitescolarites = new ArrayCollection();
    }

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getLibelleniveau(): ?string
    {
        return $this->libelleniveau;
    }

    public function setLibelleniveau(string $libelleniveau): static
    {
        $this->libelleniveau = $libelleniveau;

        return $this;
    }

    /**
     * @return Collection<int, Contrat>
     */
    public function getContrats(): Collection
    {
        return $this->contrats;
    }

    public function addContrat(Contrat $contrat): static
    {
        if (!$this->contrats->contains($contrat)) {
            $this->contrats->add($contrat);
            $contrat->setNiveaus($this);
        }

        return $this;
    }

    public function removeContrat(Contrat $contrat): static
    {
        if ($this->contrats->removeElement($contrat)) {
            // set the owning side to null (unless already changed)
            if ($contrat->getNiveaus() === $this) {
                $contrat->setNiveaus(null);
            }
        }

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
            $inscription->setNiveaus($this);
        }

        return $this;
    }

    public function removeInscription(Inscription $inscription): static
    {
        if ($this->inscriptions->removeElement($inscription)) {
            // set the owning side to null (unless already changed)
            if ($inscription->getNiveaus() === $this) {
                $inscription->setNiveaus(null);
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
            $modalitescolarite->setNiveau($this);
        }

        return $this;
    }

    public function removeModalitescolarite(Modalitescolarite $modalitescolarite): static
    {
        if ($this->modalitescolarites->removeElement($modalitescolarite)) {
            // set the owning side to null (unless already changed)
            if ($modalitescolarite->getNiveau() === $this) {
                $modalitescolarite->setNiveau(null);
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
