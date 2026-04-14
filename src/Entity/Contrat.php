<?php

namespace App\Entity;

use App\Repository\ContratRepository;
use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\Common\Collections\Collection;
use Doctrine\DBAL\Types\Types;
use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity(repositoryClass: ContratRepository::class)]
class Contrat  extends EntityBase
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\Column(length: 6, nullable: true)]
    private ?string $typecontrat = null;

    #[ORM\Column(length: 255)]
    private ?string $nomentreprise = null;

    #[ORM\Column(type: Types::DATE_MUTABLE)]
    private ?\DateTimeInterface $datedebut = null;

    #[ORM\Column(type: Types::DATE_MUTABLE)]
    private ?\DateTimeInterface $datefin = null;

    #[ORM\Column(length: 255, nullable: true)]
    private ?string $filiere = null;

    #[ORM\Column(length: 20, nullable: true)]
    private ?string $refcontrat = null;

    #[ORM\Column(length: 255, nullable: true)]
    private ?string $libdepartement = null;

    #[ORM\Column(length: 50, nullable: true)]
    private ?string $faculte = null;

    #[ORM\Column(type: Types::DATE_MUTABLE, nullable: true)]
    private ?\DateTimeInterface $datecontrat = null;

    #[ORM\Column(length: 30, nullable: true)]
    private ?string $duree = null;

    #[ORM\Column(length: 30)]
    private ?string $contratetud = null;

    #[ORM\ManyToOne(inversedBy: 'contrats')]
    private ?Anneescolaire $anneescolaire = null;

    #[ORM\ManyToOne(inversedBy: 'contrats')]
    private ?Typecontrat $typecontrats = null;

    #[ORM\ManyToOne(inversedBy: 'contrats')]
    private ?Etudiant $etudiants = null;

    #[ORM\ManyToOne(inversedBy: 'contrats')]
    private ?Entreprise $entreprises = null;

    #[ORM\Column(length: 4, nullable: true)]
    private ?string $codecompte = null;

    #[ORM\ManyToOne(inversedBy: 'contrats')]
    private ?Niveau $niveaus = null;

    /**
     * @var Collection<int, Designateur>
     */
    #[ORM\ManyToMany(targetEntity: Designateur::class, mappedBy: 'contrat')]
    private Collection $designateurs;

    #[ORM\Column(nullable: true)]
    private ?int $siteiua = null;

    public function __construct()
    {
        $this->designateurs = new ArrayCollection();
    }

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getTypecontrat(): ?string
    {
        return $this->typecontrat;
    }

    public function setTypecontrat(?string $typecontrat): static
    {
        $this->typecontrat = $typecontrat;

        return $this;
    }

    public function getNomentreprise(): ?string
    {
        return $this->nomentreprise;
    }

    public function setNomentreprise(string $nomentreprise): static
    {
        $this->nomentreprise = $nomentreprise;

        return $this;
    }

    public function getDatedebut(): ?\DateTimeInterface
    {
        return $this->datedebut;
    }

    public function setDatedebut(\DateTimeInterface $datedebut): static
    {
        $this->datedebut = $datedebut;

        return $this;
    }

    public function getDatefin(): ?\DateTimeInterface
    {
        return $this->datefin;
    }

    public function setDatefin(\DateTimeInterface $datefin): static
    {
        $this->datefin = $datefin;

        return $this;
    }

    public function getFiliere(): ?string
    {
        return $this->filiere;
    }

    public function setFiliere(?string $filiere): static
    {
        $this->filiere = $filiere;

        return $this;
    }

    public function getRefcontrat(): ?string
    {
        return $this->refcontrat;
    }

    public function setRefcontrat(?string $refcontrat): static
    {
        $this->refcontrat = $refcontrat;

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

    public function getDatecontrat(): ?\DateTimeInterface
    {
        return $this->datecontrat;
    }

    public function setDatecontrat(?\DateTimeInterface $datecontrat): static
    {
        $this->datecontrat = $datecontrat;

        return $this;
    }

    public function getDuree(): ?string
    {
        return $this->duree;
    }

    public function setDuree(?string $duree): static
    {
        $this->duree = $duree;

        return $this;
    }

    public function getContratetud(): ?string
    {
        return $this->contratetud;
    }

    public function setContratetud(string $contratetud): static
    {
        $this->contratetud = $contratetud;

        return $this;
    }

    public function getAnneescolaire(): ?Anneescolaire
    {
        return $this->anneescolaire;
    }

    public function setAnneescolaire(?Anneescolaire $anneescolaire): static
    {
        $this->anneescolaire = $anneescolaire;

        return $this;
    }

    public function getTypecontrats(): ?Typecontrat
    {
        return $this->typecontrats;
    }

    public function setTypecontrats(?Typecontrat $typecontrats): static
    {
        $this->typecontrats = $typecontrats;

        return $this;
    }

    public function getEtudiants(): ?Etudiant
    {
        return $this->etudiants;
    }

    public function setEtudiants(?Etudiant $etudiants): static
    {
        $this->etudiants = $etudiants;

        return $this;
    }

    public function getEntreprises(): ?Entreprise
    {
        return $this->entreprises;
    }

    public function setEntreprises(?Entreprise $entreprises): static
    {
        $this->entreprises = $entreprises;

        return $this;
    }

    public function getCodecompte(): ?string
    {
        return $this->codecompte;
    }

    public function setCodecompte(?string $codecompte): static
    {
        $this->codecompte = $codecompte;

        return $this;
    }

    public function getNiveaus(): ?Niveau
    {
        return $this->niveaus;
    }

    public function setNiveaus(?Niveau $niveaus): static
    {
        $this->niveaus = $niveaus;

        return $this;
    }

    /**
     * @return Collection<int, Designateur>
     */
    public function getDesignateurs(): Collection
    {
        return $this->designateurs;
    }

    public function addDesignateur(Designateur $designateur): static
    {
        if (!$this->designateurs->contains($designateur)) {
            $this->designateurs->add($designateur);
            $designateur->addContrat($this);
        }

        return $this;
    }

    public function removeDesignateur(Designateur $designateur): static
    {
        if ($this->designateurs->removeElement($designateur)) {
            $designateur->removeContrat($this);
        }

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
