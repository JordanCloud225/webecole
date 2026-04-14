<?php

namespace App\Entity;

use App\Repository\AnneescolaireRepository;
use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\Common\Collections\Collection;
use Symfony\Component\Serializer\Annotation\Groups;

use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity(repositoryClass: AnneescolaireRepository::class)]
class Anneescolaire   extends EntityBase
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    #[Groups(["show:liste","show:annee"])]
    private ?int $id = null;
 
    #[ORM\Column(length: 10)]
    #[Groups(["show:liste","show:annee"])]
    private ?string $libelleannee = null;

    /**
     * @var Collection<int, Contrat>
     */
    #[ORM\OneToMany(targetEntity: Contrat::class, mappedBy: 'anneescolaire')]
    private Collection $contrats;

    /**
     * @var Collection<int, Inscription>
     */
    #[ORM\OneToMany(targetEntity: Inscription::class, mappedBy: 'anneescolaires')]
    private Collection $inscriptions;

    /**
     * @var Collection<int, Modalitepaiement>
     */
    #[ORM\OneToMany(targetEntity: Modalitepaiement::class, mappedBy: 'anneescolaire')]
    private Collection $modalitepaiements;

    /**
     * @var Collection<int, Conducteur>
     */
    #[ORM\OneToMany(targetEntity: Conducteur::class, mappedBy: 'anneescolaire')]
    private Collection $conducteurs;

    /**
     * @var Collection<int, Scolarite>
     */
    #[ORM\OneToMany(targetEntity: Scolarite::class, mappedBy: 'anneescolaire')]
    private Collection $scolarites;


    /**
     * @var Collection<int, Modalitescolarite>
     */
    #[ORM\OneToMany(targetEntity: Modalitescolarite::class, mappedBy: 'anneescolaire')]
    private Collection $modalitescolarites;

    /**
     * @var Collection<int, Tarifformation>
     */
    #[ORM\OneToMany(targetEntity: Tarifformation::class, mappedBy: 'anneescolaire')]
    private Collection $tarifformations;

    /**
     * @var Collection<int, Tarifcar>
     */
    #[ORM\OneToMany(targetEntity: Tarifcar::class, mappedBy: 'anneescolaire')]
    private Collection $tarifcars;

    public function __construct()
    {
        $this->contrats = new ArrayCollection();
        $this->inscriptions = new ArrayCollection();
        $this->modalitepaiements = new ArrayCollection();
        $this->conducteurs = new ArrayCollection();
        $this->scolarites = new ArrayCollection();
        $this->modalitescolarites = new ArrayCollection();
        $this->tarifformations = new ArrayCollection();
        $this->tarifcars = new ArrayCollection();
    }

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getLibelleannee(): ?string
    {
        return $this->libelleannee;
    }

    public function setLibelleannee(string $libelleannee): static
    {
        $this->libelleannee = $libelleannee;

        return $this;
    }
    public function __toString():string
    {
        return  $this->libelleannee;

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
            $contrat->setAnneescolaire($this);
        }

        return $this;
    }

    public function removeContrat(Contrat $contrat): static
    {
        if ($this->contrats->removeElement($contrat)) {
            // set the owning side to null (unless already changed)
            if ($contrat->getAnneescolaire() === $this) {
                $contrat->setAnneescolaire(null);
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
            $inscription->setAnneescolaires($this);
        }

        return $this;
    }

    public function removeInscription(Inscription $inscription): static
    {
        if ($this->inscriptions->removeElement($inscription)) {
            // set the owning side to null (unless already changed)
            if ($inscription->getAnneescolaires() === $this) {
                $inscription->setAnneescolaires(null);
            }
        }

        return $this;
    }

    /**
     * @return Collection<int, Modalitepaiement>
     */
    public function getModalitepaiements(): Collection
    {
        return $this->modalitepaiements;
    }

    public function addModalitepaiement(Modalitepaiement $modalitepaiement): static
    {
        if (!$this->modalitepaiements->contains($modalitepaiement)) {
            $this->modalitepaiements->add($modalitepaiement);
            $modalitepaiement->setAnneescolaire($this);
        }

        return $this;
    }

    public function removeModalitepaiement(Modalitepaiement $modalitepaiement): static
    {
        if ($this->modalitepaiements->removeElement($modalitepaiement)) {
            // set the owning side to null (unless already changed)
            if ($modalitepaiement->getAnneescolaire() === $this) {
                $modalitepaiement->setAnneescolaire(null);
            }
        }

        return $this;
    }

    /**
     * @return Collection<int, Conducteur>
     */
    public function getConducteurs(): Collection
    {
        return $this->conducteurs;
    }

    public function addConducteur(Conducteur $conducteur): static
    {
        if (!$this->conducteurs->contains($conducteur)) {
            $this->conducteurs->add($conducteur);
            $conducteur->setAnneescolaire($this);
        }

        return $this;
    }

    public function removeConducteur(Conducteur $conducteur): static
    {
        if ($this->conducteurs->removeElement($conducteur)) {
            // set the owning side to null (unless already changed)
            if ($conducteur->getAnneescolaire() === $this) {
                $conducteur->setAnneescolaire(null);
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
            $scolarite->setAnneescolaire($this);
        }

        return $this;
    }

    public function removeScolarite(Scolarite $scolarite): static
    {
        if ($this->scolarites->removeElement($scolarite)) {
            // set the owning side to null (unless already changed)
            if ($scolarite->getAnneescolaire() === $this) {
                $scolarite->setAnneescolaire(null);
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
            $modalitescolarite->setAnneescolaire($this);
        }

        return $this;
    }

    public function removeModalitescolarite(Modalitescolarite $modalitescolarite): static
    {
        if ($this->modalitescolarites->removeElement($modalitescolarite)) {
            // set the owning side to null (unless already changed)
            if ($modalitescolarite->getAnneescolaire() === $this) {
                $modalitescolarite->setAnneescolaire(null);
            }
        }

        return $this;
    }

    /**
     * @return Collection<int, Tarifformation>
     */
    public function getTarifformations(): Collection
    {
        return $this->tarifformations;
    }

    public function addTarifformation(Tarifformation $tarifformation): static
    {
        if (!$this->tarifformations->contains($tarifformation)) {
            $this->tarifformations->add($tarifformation);
            $tarifformation->setAnneescolaire($this);
        }

        return $this;
    }

    public function removeTarifformation(Tarifformation $tarifformation): static
    {
        if ($this->tarifformations->removeElement($tarifformation)) {
            // set the owning side to null (unless already changed)
            if ($tarifformation->getAnneescolaire() === $this) {
                $tarifformation->setAnneescolaire(null);
            }
        }

        return $this;
    }

    /**
     * @return Collection<int, Tarifcar>
     */
    public function getTarifcars(): Collection
    {
        return $this->tarifcars;
    }

    public function addTarifcar(Tarifcar $tarifcar): static
    {
        if (!$this->tarifcars->contains($tarifcar)) {
            $this->tarifcars->add($tarifcar);
            $tarifcar->setAnneescolaire($this);
        }

        return $this;
    }

    public function removeTarifcar(Tarifcar $tarifcar): static
    {
        if ($this->tarifcars->removeElement($tarifcar)) {
            // set the owning side to null (unless already changed)
            if ($tarifcar->getAnneescolaire() === $this) {
                $tarifcar->setAnneescolaire(null);
            }
        }

        return $this;
    }
}
