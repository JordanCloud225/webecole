<?php

namespace App\Entity;

use App\Repository\UrgencemedicaleRepository;
use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity(repositoryClass: UrgencemedicaleRepository::class)]
class Urgencemedicale extends EntityBase
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\Column(length: 255, nullable: true)]
    
    private ?string $annescolaire = null;

    #[ORM\Column(length: 255, nullable: true)]
    private ?string $nometud = null;

    #[ORM\Column(length: 255, nullable: true)]
    private ?string $prenetud = null;

    #[ORM\Column(length: 255, nullable: true)]
    private ?string $matetud = null;

    #[ORM\Column(nullable: true)]
    private ?bool $asthme = null;

    #[ORM\Column(nullable: true)]
    private ?bool $drepano = null;

    #[ORM\Column(nullable: true)]
    private ?bool $diabete = null;

    #[ORM\Column(nullable: true)]
    private ?bool $hta = null;

    #[ORM\Column(length: 255, nullable: true)]
    private ?string $pathologies = null;

    #[ORM\Column(length: 255, nullable: true)]
    private ?string $tailletud = null;

    #[ORM\Column(length: 255, nullable: true)]
    private ?string $poids = null;

    #[ORM\Column(nullable: true)]
    private ?bool $rhesuspositif = null;

    #[ORM\Column(nullable: true)]
    private ?bool $rhesusnegatif = null;

    #[ORM\Column(length: 255, nullable: true)]
    private ?string $groupesanguin = null;

    #[ORM\Column(nullable: true)]
    private ?bool $assure = null;

    #[ORM\Column(nullable: true)]
    private ?bool $nonassure = null;

    #[ORM\Column(length: 255, nullable: true)]
    private ?string $typeassurance = null;

    #[ORM\Column(nullable: true)]
    private ?bool $chu = null;

    #[ORM\Column(nullable: true)]
    private ?bool $clinique = null;

    #[ORM\Column(nullable: true)]
    private ?bool $preciser = null;

    #[ORM\Column(length: 255, nullable: true)]
    private ?string $observation = null;

    #[ORM\Column(length: 255, nullable: true)]
    private ?string $nomurgence = null;

    #[ORM\Column(length: 255, nullable: true)]
    private ?string $prenomurgence = null;

    #[ORM\Column(length: 255, nullable: true)]
    private ?string $contact = null;

    #[ORM\Column(length: 255, nullable: true)]
    private ?string $codclass = null;

    #[ORM\Column(length: 255, nullable: true)]
    private ?string $filiere = null;

    #[ORM\Column(nullable: true)]
    private ?int $siteiua = null;

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getAnnescolaire(): ?string
    {
        return $this->annescolaire;
    }

    public function setAnnescolaire(?string $annescolaire): static
    {
        $this->annescolaire = $annescolaire;

        return $this;
    }

    public function getNometud(): ?string
    {
        return $this->nometud;
    }

    public function setNometud(?string $nometud): static
    {
        $this->nometud = $nometud;

        return $this;
    }

    public function getPrenetud(): ?string
    {
        return $this->prenetud;
    }

    public function setPrenetud(?string $prenetud): static
    {
        $this->prenetud = $prenetud;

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

    public function isAsthme(): ?bool
    {
        return $this->asthme;
    }

    public function setAsthme(?bool $asthme): static
    {
        $this->asthme = $asthme;

        return $this;
    }

    public function isDrepano(): ?bool
    {
        return $this->drepano;
    }

    public function setDrepano(?bool $drepano): static
    {
        $this->drepano = $drepano;

        return $this;
    }

    public function isDiabete(): ?bool
    {
        return $this->diabete;
    }

    public function setDiabete(?bool $diabete): static
    {
        $this->diabete = $diabete;

        return $this;
    }

    public function isHta(): ?bool
    {
        return $this->hta;
    }

    public function setHta(?bool $hta): static
    {
        $this->hta = $hta;

        return $this;
    }

    public function getPathologies(): ?string
    {
        return $this->pathologies;
    }

    public function setPathologies(?string $pathologies): static
    {
        $this->pathologies = $pathologies;

        return $this;
    }

    public function getTailletud(): ?string
    {
        return $this->tailletud;
    }

    public function setTailletud(?string $tailletud): static
    {
        $this->tailletud = $tailletud;

        return $this;
    }

    public function getPoids(): ?string
    {
        return $this->poids;
    }

    public function setPoids(?string $poids): static
    {
        $this->poids = $poids;

        return $this;
    }

    public function isRhesuspositif(): ?bool
    {
        return $this->rhesuspositif;
    }

    public function setRhesuspositif(?bool $rhesuspositif): static
    {
        $this->rhesuspositif = $rhesuspositif;

        return $this;
    }

    public function isRhesusnegatif(): ?bool
    {
        return $this->rhesusnegatif;
    }

    public function setRhesusnegatif(?bool $rhesusnegatif): static
    {
        $this->rhesusnegatif = $rhesusnegatif;

        return $this;
    }

    public function getGroupesanguin(): ?string
    {
        return $this->groupesanguin;
    }

    public function setGroupesanguin(?string $groupesanguin): static
    {
        $this->groupesanguin = $groupesanguin;

        return $this;
    }

    public function isAssure(): ?bool
    {
        return $this->assure;
    }

    public function setAssure(?bool $assure): static
    {
        $this->assure = $assure;

        return $this;
    }

    public function isNonassure(): ?bool
    {
        return $this->nonassure;
    }

    public function setNonassure(?bool $nonassure): static
    {
        $this->nonassure = $nonassure;

        return $this;
    }

    public function getTypeassurance(): ?string
    {
        return $this->typeassurance;
    }

    public function setTypeassurance(?string $typeassurance): static
    {
        $this->typeassurance = $typeassurance;

        return $this;
    }

    public function isChu(): ?bool
    {
        return $this->chu;
    }

    public function setChu(?bool $chu): static
    {
        $this->chu = $chu;

        return $this;
    }

    public function isClinique(): ?bool
    {
        return $this->clinique;
    }

    public function setClinique(?bool $clinique): static
    {
        $this->clinique = $clinique;

        return $this;
    }

    public function isPreciser(): ?bool
    {
        return $this->preciser;
    }

    public function setPreciser(?bool $preciser): static
    {
        $this->preciser = $preciser;

        return $this;
    }

    public function getObservation(): ?string
    {
        return $this->observation;
    }

    public function setObservation(?string $observation): static
    {
        $this->observation = $observation;

        return $this;
    }

    public function getNomurgence(): ?string
    {
        return $this->nomurgence;
    }

    public function setNomurgence(?string $nomurgence): static
    {
        $this->nomurgence = $nomurgence;

        return $this;
    }

    public function getPrenomurgence(): ?string
    {
        return $this->prenomurgence;
    }

    public function setPrenomurgence(?string $prenomurgence): static
    {
        $this->prenomurgence = $prenomurgence;

        return $this;
    }

    public function getContact(): ?string
    {
        return $this->contact;
    }

    public function setContact(?string $contact): static
    {
        $this->contact = $contact;

        return $this;
    }

    public function getCodclass(): ?string
    {
        return $this->codclass;
    }

    public function setCodclass(?string $codclass): static
    {
        $this->codclass = $codclass;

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
