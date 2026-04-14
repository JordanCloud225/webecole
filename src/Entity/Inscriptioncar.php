<?php

namespace App\Entity;

use App\Repository\InscriptioncarRepository;
use Doctrine\DBAL\Types\Types;
use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity(repositoryClass: InscriptioncarRepository::class)]
class Inscriptioncar extends EntityBase
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\Column(length: 255, nullable: true)]
    private ?string $anneescolaire = null;

    #[ORM\Column(length: 255, nullable: true)]
    private ?string $matetud = null;

    #[ORM\Column(length: 255, nullable: true)]
    private ?string $nometud = null;

    #[ORM\Column(length: 255, nullable: true)]
    private ?string $prenometud = null;

    #[ORM\Column(length: 255, nullable: true)]
    private ?string $libelleinscriptionformation = null;

    #[ORM\Column(type: Types::DATE_MUTABLE, nullable: true)]
    private ?\DateTimeInterface $dateinscription = null;

    #[ORM\Column(type: Types::DECIMAL, precision: 10, scale: 2, nullable: true)]
    private ?string $remise = null;

    #[ORM\Column(type: Types::DECIMAL, precision: 10, scale: 2, nullable: true)]
    private ?string $montant = null;

    #[ORM\Column(type: Types::DECIMAL, precision: 10, scale: 2, nullable: true)]
    private ?string $solde = null;

    #[ORM\Column(nullable: true)]
    private ?bool $oriente = null;

    #[ORM\Column(nullable: true)]
    private ?bool $redoublant = null;

    #[ORM\Column(nullable: true)]
    private ?bool $prisenecharge = null;

    #[ORM\Column(nullable: true)]
    private ?bool $enattentte = null;

    #[ORM\Column(nullable: true)]
    private ?bool $redouble = null;

    #[ORM\Column(nullable: true)]
    private ?bool $neredouble = null;

    #[ORM\Column(nullable: true)]
    private ?bool $concours = null;

    #[ORM\Column(nullable: true)]
    private ?bool $inscription = null;

    #[ORM\Column(nullable: true)]
    private ?bool $reinscription = null;

    #[ORM\Column(type: Types::DECIMAL, precision: 10, scale: 2, nullable: true)]
    private ?string $mtreduct = null;

    #[ORM\Column(type: Types::DECIMAL, precision: 10, scale: 2, nullable: true)]
    private ?string $mtremise = null;

    #[ORM\Column(length: 255, nullable: true)]
    private ?string $autoriserpar = null;

    #[ORM\Column(length: 255, nullable: true)]
    private ?string $mtlettre = null;

    #[ORM\Column(type: Types::DECIMAL, precision: 10, scale: 2, nullable: true)]
    private ?string $mtinscription = null;

    #[ORM\Column(type: Types::DECIMAL, precision: 10, scale: 2, nullable: true)]
    private ?string $mtcar = null;

    #[ORM\Column(length: 255, nullable: true)]
    private ?string $lignecar = null;

    #[ORM\Column(length: 255, nullable: true)]
    private ?string $modalitesotra = null;

    #[ORM\Column(length: 255, nullable: true)]
    private ?string $mois = null;

    #[ORM\Column(nullable: true)]
    private ?int $siteiua = null;

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getAnneescolaire(): ?string
    {
        return $this->anneescolaire;
    }

    public function setAnneescolaire(?string $anneescolaire): static
    {
        $this->anneescolaire = $anneescolaire;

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

    public function getNometud(): ?string
    {
        return $this->nometud;
    }

    public function setNometud(?string $nometud): static
    {
        $this->nometud = $nometud;

        return $this;
    }

    public function getPrenometud(): ?string
    {
        return $this->prenometud;
    }

    public function setPrenometud(?string $prenometud): static
    {
        $this->prenometud = $prenometud;

        return $this;
    }

    public function getLibelleinscriptionformation(): ?string
    {
        return $this->libelleinscriptionformation;
    }

    public function setLibelleinscriptionformation(?string $libelleinscriptionformation): static
    {
        $this->libelleinscriptionformation = $libelleinscriptionformation;

        return $this;
    }

    public function getDateinscription(): ?\DateTimeInterface
    {
        return $this->dateinscription;
    }

    public function setDateinscription(?\DateTimeInterface $dateinscription): static
    {
        $this->dateinscription = $dateinscription;

        return $this;
    }

    public function getRemise(): ?string
    {
        return $this->remise;
    }

    public function setRemise(?string $remise): static
    {
        $this->remise = $remise;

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

    public function getSolde(): ?string
    {
        return $this->solde;
    }

    public function setSolde(?string $solde): static
    {
        $this->solde = $solde;

        return $this;
    }

    public function isOriente(): ?bool
    {
        return $this->oriente;
    }

    public function setOriente(?bool $oriente): static
    {
        $this->oriente = $oriente;

        return $this;
    }

    public function isRedoublant(): ?bool
    {
        return $this->redoublant;
    }

    public function setRedoublant(?bool $redoublant): static
    {
        $this->redoublant = $redoublant;

        return $this;
    }

    public function isPrisenecharge(): ?bool
    {
        return $this->prisenecharge;
    }

    public function setPrisenecharge(?bool $prisenecharge): static
    {
        $this->prisenecharge = $prisenecharge;

        return $this;
    }

    public function isEnattentte(): ?bool
    {
        return $this->enattentte;
    }

    public function setEnattentte(?bool $enattentte): static
    {
        $this->enattentte = $enattentte;

        return $this;
    }

    public function isRedouble(): ?bool
    {
        return $this->redouble;
    }

    public function setRedouble(?bool $redouble): static
    {
        $this->redouble = $redouble;

        return $this;
    }

    public function isNeredouble(): ?bool
    {
        return $this->neredouble;
    }

    public function setNeredouble(?bool $neredouble): static
    {
        $this->neredouble = $neredouble;

        return $this;
    }

    public function isConcours(): ?bool
    {
        return $this->concours;
    }

    public function setConcours(?bool $concours): static
    {
        $this->concours = $concours;

        return $this;
    }

    public function isInscription(): ?bool
    {
        return $this->inscription;
    }

    public function setInscription(?bool $inscription): static
    {
        $this->inscription = $inscription;

        return $this;
    }

    public function isReinscription(): ?bool
    {
        return $this->reinscription;
    }

    public function setReinscription(?bool $reinscription): static
    {
        $this->reinscription = $reinscription;

        return $this;
    }

    public function getMtreduct(): ?string
    {
        return $this->mtreduct;
    }

    public function setMtreduct(?string $mtreduct): static
    {
        $this->mtreduct = $mtreduct;

        return $this;
    }

    public function getMtremise(): ?string
    {
        return $this->mtremise;
    }

    public function setMtremise(?string $mtremise): static
    {
        $this->mtremise = $mtremise;

        return $this;
    }

    public function getAutoriserpar(): ?string
    {
        return $this->autoriserpar;
    }

    public function setAutoriserpar(?string $autoriserpar): static
    {
        $this->autoriserpar = $autoriserpar;

        return $this;
    }

    public function getMtlettre(): ?string
    {
        return $this->mtlettre;
    }

    public function setMtlettre(?string $mtlettre): static
    {
        $this->mtlettre = $mtlettre;

        return $this;
    }

    public function getMtinscription(): ?string
    {
        return $this->mtinscription;
    }

    public function setMtinscription(?string $mtinscription): static
    {
        $this->mtinscription = $mtinscription;

        return $this;
    }

    public function getMtcar(): ?string
    {
        return $this->mtcar;
    }

    public function setMtcar(?string $mtcar): static
    {
        $this->mtcar = $mtcar;

        return $this;
    }

    public function getLignecar(): ?string
    {
        return $this->lignecar;
    }

    public function setLignecar(?string $lignecar): static
    {
        $this->lignecar = $lignecar;

        return $this;
    }

    public function getModalitesotra(): ?string
    {
        return $this->modalitesotra;
    }

    public function setModalitesotra(?string $modalitesotra): static
    {
        $this->modalitesotra = $modalitesotra;

        return $this;
    }

    public function getMois(): ?string
    {
        return $this->mois;
    }

    public function setMois(?string $mois): static
    {
        $this->mois = $mois;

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
