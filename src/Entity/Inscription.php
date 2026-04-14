<?php

namespace App\Entity;

use App\Repository\InscriptionRepository;
use Doctrine\DBAL\Types\Types;
use Doctrine\ORM\Mapping as ORM;
use Symfony\Component\Serializer\Annotation\Groups;

#[ORM\Entity(repositoryClass: InscriptionRepository::class)]
class Inscription extends EntityBase
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    #[Groups(["show:liste"])]
    private ?int $id = null;

    #[ORM\ManyToOne(inversedBy: 'inscriptions')]
    #[Groups(["show:liste"])]
    #[MaxDepth(2)]
    private ?Anneescolaire $anneescolaires = null;

    #[ORM\ManyToOne(inversedBy: 'inscriptions')]
    #[Groups(["show:liste"])]
    #[MaxDepth(2)]
    private ?Etudiant $etudiants = null;

    #[ORM\Column(length: 120)]
    #[Groups(["show:liste"])]
    private ?string $codclass = null;

    #[ORM\Column(length: 50, nullable: true)]
    #[Groups(["show:liste"])]
    private ?string $nometud = null;

    #[ORM\Column(length: 70)]
    #[Groups(["show:liste"])]
    private ?string $prenometud = null;

    #[ORM\Column(type: Types::DATE_MUTABLE)]
    #[Groups(["show:liste"])]
    private ?\DateTimeInterface $dateinscription = null;

    #[ORM\Column(length: 10, nullable: true)]
    private ?string $codannecompo = null;

    #[ORM\Column(nullable: true)]
    private ?int $remise = null;

    #[ORM\Column(nullable: true)]
    #[Groups(["show:liste"])]
    private ?int $montant = null;

    #[ORM\Column(nullable: true)]
    #[Groups(["show:liste"])]
    private ?int $solde = null;

    #[ORM\Column(nullable: true)]
    #[Groups(["show:liste"])]
    private ?bool $oriente = null;

    #[ORM\Column(nullable: true)]
    #[Groups(["show:liste"])]
    private ?bool $redoublant = null;

    #[ORM\Column(nullable: true)]
    private ?bool $priseencharge = null;

    #[ORM\Column(nullable: true)]
    private ?bool $enattente = null;

    #[ORM\Column(nullable: true)]
    #[Groups(["show:liste"])]
    private ?bool $redouble = null;

    #[ORM\Column(nullable: true)]
    private ?bool $nonredouble = null;

    #[ORM\Column(nullable: true)]
    private ?bool $concours = null;

    #[ORM\Column(length: 30, nullable: true)]
    private ?string $orientations = null;

    #[ORM\Column(length: 40, nullable: true)]
    #[Groups(["show:liste"])]
    private ?string $statut = null;

    #[ORM\Column(nullable: true)]
    private ?bool $inscription = null;

    #[ORM\Column(nullable: true)]
    private ?bool $reinscription = null;

    #[ORM\Column(nullable: true)]
    private ?bool $red = null;

    #[ORM\Column(length: 3, nullable: true)]
    private ?string $nat = null;

    #[ORM\Column(nullable: true)]
    private ?bool $nerouble = null;

    #[ORM\Column(nullable: true)]
    private ?bool $nred = null;

    #[ORM\Column(length: 14, nullable: true)]
    private ?string $modulationsins = null;

    #[ORM\Column(length: 50, nullable: true)]
    private ?string $filiere = null;

    #[ORM\Column(length: 50, nullable: true)]
    private ?string $nfactins = null;

    #[ORM\Column(nullable: true)]
    private ?int $echeancej = null;

    #[ORM\Column(nullable: true)]
    private ?int $echeancef = null;

    #[ORM\Column(nullable: true)]
    private ?int $echeancem = null;

    #[ORM\Column(nullable: true)]
    private ?int $echeancea = null;

    #[ORM\Column(nullable: true)]
    private ?int $echeancemai = null;

    #[ORM\Column(nullable: true)]
    private ?int $echeancejuin = null;

    #[ORM\Column(nullable: true)]
    private ?int $echeancejuill = null;

    #[ORM\Column(nullable: true)]
    private ?int $echeanceaout = null;

    #[ORM\Column(nullable: true)]
    private ?int $echeancesept = null;

    #[ORM\Column(nullable: true)]
    private ?int $echeanceoct = null;

    #[ORM\Column(nullable: true)]
    private ?int $echeancenov = null;

    #[ORM\Column(nullable: true)]
    private ?int $echeancedec = null;

    #[ORM\Column(nullable: true)]
    private ?float $pourcentage = null;

    #[ORM\Column(nullable: true)]
    private ?int $mtremise = null;

    #[ORM\Column(length: 255, nullable: true)]
    private ?string $mtlettre = null;

    #[ORM\Column(nullable: true)]
    private ?int $mtreduction = null;

    #[ORM\Column(nullable: true)]
    private ?int $totmt = null;

    #[ORM\Column(length: 70, nullable: true)]
    private ?string $signataire = null;

    #[ORM\Column(nullable: true)]
    private ?bool $photo = null;

    #[ORM\Column(nullable: true)]
    private ?bool $extrait = null;

    #[ORM\Column(length: 4, nullable: true)]
    private ?string $codedepart = null;

    #[ORM\Column(nullable: true)]
    private ?int $codecpteinscription = null;

    #[ORM\Column(nullable: true)]
    private ?int $fraistage = null;

    #[ORM\Column(nullable: true)]
    private ?int $fraisannexe = null;

    #[ORM\Column(nullable: true)]
    private ?int $montantscolarite = null;

    #[ORM\Column(nullable: true)]
    private ?int $montinscription = null;

    #[ORM\Column(nullable: true)]
    private ?string $compteclient = null;

    #[ORM\Column(nullable: true)]
    private ?int $mtclient = null;

    #[ORM\Column(length: 10, nullable: true)]
    private ?string $annevaliunit = null;

    #[ORM\Column(length: 20, nullable: true)]
    private ?string $autoinscrire = null;

    #[ORM\Column(nullable: true)]
    private ?int $soldeant = null;

    #[ORM\Column(nullable: true)]
    private ?bool $validersoldant = null;

    #[ORM\Column(nullable: true)]
    private ?int $totpayecheance = null;

    #[ORM\Column(length: 20, nullable: true)]
    private ?string $autoriserremisepar = null;

    #[ORM\Column(nullable: true)]
    private ?bool $frais1 = null;

    #[ORM\Column(nullable: true)]
    private ?bool $frais2 = null;

    #[ORM\Column(nullable: true)]
    private ?int $codecptescolaire = null;

    #[ORM\Column(nullable: true)]
    private ?int $codecpteclass = null;

    #[ORM\Column(length: 10, nullable: true)]
    private ?string $type = null;

    #[ORM\Column(nullable: true)]
    private ?bool $rame = null;

    #[ORM\Column(length: 25, nullable: true)]
    private ?string $fonctsignataire = null;

    #[ORM\Column(nullable: true)]
    private ?bool $pcmsrs = null;

    #[ORM\Column(nullable: true)]
    private ?bool $pciua = null;

    #[ORM\Column(type: Types::SMALLINT, nullable: true)]
    private ?int $separe = null;

    #[ORM\Column(length: 255, nullable: true)]
    private ?string $soussigner = null;

    #[ORM\Column(length: 255, nullable: true)]
    private ?string $operateurinscription = null;

    #[ORM\Column(length: 255, nullable: true)]
    private ?string $autoriserpar = null;

    #[ORM\Column(nullable: true)]
    private ?int $mtdeces = null;

    #[ORM\Column(nullable: true)]
    private ?int $mtreductionapres = null;

    #[ORM\Column(nullable: true)]
    private ?int $mtabandon = null;

    #[ORM\Column(length: 25, nullable: true)]
    private ?string $pertesurcreant = null;

    #[ORM\Column(length: 30, nullable: true)]
    private ?string $libdepart = null;

    #[ORM\Column(nullable: true)]
    private ?int $pureprisematiere = null;

    #[ORM\Column(nullable: true)]
    private ?int $mtrepmatiere = null;

    #[ORM\Column(nullable: true)]
    private ?int $nbrmatiere = null;

    #[ORM\Column(nullable: true)]
    private ?int $montantsotra = null;

    #[ORM\Column(nullable: true)]
    private ?int $soldesotra = null;

    #[ORM\Column(type: Types::DATE_MUTABLE, nullable: true)]
    private ?\DateTimeInterface $datesotra = null;

    #[ORM\Column(nullable: true)]
    private ?int $mtlogements = null;

    #[ORM\Column(nullable: true)]
    private ?int $mttransport = null;

    #[ORM\Column(nullable: true)]
    private ?bool $vtrans = null;

    #[ORM\Column(length: 255, nullable: true)]
    private ?string $gvlogement = null;

    #[ORM\Column(nullable: true)]
    private ?bool $vlogemt = null;

    #[ORM\Column(nullable: true)]
    private ?bool $vlogtrans = null;

    #[ORM\Column(nullable: true)]
    private ?int $mttotsotra = null;

    #[ORM\Column(nullable: true)]
    private ?bool $nonoriente = null;

    #[ORM\Column(nullable: true)]
    private ?bool $enattenteaffect = null;

    #[ORM\Column(nullable: true)]
    private ?bool $reaffecte = null;

    #[ORM\Column(nullable: true)]
    private ?bool $inscriptionprovisoire = null;

    #[ORM\Column(nullable: true)]
    private ?int $soldenegatif = null;

    #[ORM\Column(length: 70, nullable: true)]
    private ?string $auteurmotif = null;

    #[ORM\Column(type: Types::DATE_MUTABLE, nullable: true)]
    private ?\DateTimeInterface $datemotif = null;

    #[ORM\Column(type: Types::TIME_MUTABLE, nullable: true)]
    private ?\DateTimeInterface $heuremotif = null;

    #[ORM\Column(length: 25, nullable: true)]
    private ?string $codeannereprise = null;

    #[ORM\Column(length: 80, nullable: true)]
    private ?string $codeclassreprise = null;

    #[ORM\Column(nullable: true)]
    private ?bool $doublereinscript = null;

    #[ORM\Column(nullable: true)]
    private ?int $mtconvo = null;

    #[ORM\Column(nullable: true)]
    private ?int $cumulmontant = null;

    #[ORM\Column(nullable: true)]
    private ?int $cumulsold = null;

    #[ORM\Column(nullable: true)]
    private ?int $mtsoldeconvo = null;

    #[ORM\Column(length: 255, nullable: true)]
    private ?string $faculte = null;

    #[ORM\Column(length: 70, nullable: true)]
    private ?string $departement = null;

    #[ORM\Column(nullable: true)]
    private ?bool $soutenance = null;

    #[ORM\Column(nullable: true)]
    private ?bool $desister = null;

    #[ORM\Column(nullable: true)]
    private ?bool $formationcontinuesoir = null;

    #[ORM\Column(nullable: true)]
    private ?bool $formatcontligne = null;

    #[ORM\Column(nullable: true)]
    private ?bool $etudiantmilitaire = null;

    #[ORM\Column(length: 80, nullable: true)]
    private ?string $auteurajout = null;

    #[ORM\Column(type: Types::DATE_MUTABLE, nullable: true)]
    private ?\DateTimeInterface $dateajout = null;

    #[ORM\Column(type: Types::TIME_MUTABLE, nullable: true)]
    private ?\DateTimeInterface $heureajout = null;

    #[ORM\Column(nullable: true)]
    private ?bool $orienteing = null;

    #[ORM\ManyToOne(inversedBy: 'inscriptions')]
    #[Groups(["show:liste"])]
    #[MaxDepth(2)]
    private ?Filiere $filieres = null;

    #[ORM\ManyToOne(inversedBy: 'inscriptions')]
    #[Groups(["show:liste"])]
    #[MaxDepth(2)]
    private ?Niveau $niveaus = null;

    #[ORM\Column(length: 70, nullable: true)]
    private ?string $codegroupclass = null;

    #[ORM\Column(length: 25, nullable: true)]
    #[Groups(["show:liste"])]
    private ?string $matetud = null;

    #[ORM\Column(length: 25, nullable: true)]
    private ?string $modalites = null;

    #[ORM\Column]
    private ?int $siteiua = null;

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getAnneescolaires(): ?Anneescolaire
    {
        return $this->anneescolaires;
    }

    public function setAnneescolaires(?Anneescolaire $anneescolaires): static
    {
        $this->anneescolaires = $anneescolaires;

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

    public function getCodclass(): ?string
    {
        return $this->codclass;
    }

    public function setCodclass(string $codclass): static
    {
        $this->codclass = $codclass;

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

    public function setPrenometud(string $prenometud): static
    {
        $this->prenometud = $prenometud;

        return $this;
    }

    public function getDateinscription(): ?\DateTimeInterface
    {
        return $this->dateinscription;
    }

    public function setDateinscription(\DateTimeInterface $dateinscription): static
    {
        $this->dateinscription = $dateinscription;

        return $this;
    }

    public function getCodannecompo(): ?string
    {
        return $this->codannecompo;
    }

    public function setCodannecompo(?string $codannecompo): static
    {
        $this->codannecompo = $codannecompo;

        return $this;
    }

    public function getRemise(): ?int
    {
        return $this->remise;
    }

    public function setRemise(?int $remise): static
    {
        $this->remise = $remise;

        return $this;
    }

    public function getMontant(): ?int
    {
        return $this->montant;
    }

    public function setMontant(?int $montant): static
    {
        $this->montant = $montant;

        return $this;
    }

    public function getSolde(): ?int
    {
        return $this->solde;
    }

    public function setSolde(?int $solde): static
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

    public function isPriseencharge(): ?bool
    {
        return $this->priseencharge;
    }

    public function setPriseencharge(?bool $priseencharge): static
    {
        $this->priseencharge = $priseencharge;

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

    public function isRedouble(): ?bool
    {
        return $this->redouble;
    }

    public function setRedouble(?bool $redouble): static
    {
        $this->redouble = $redouble;

        return $this;
    }

    public function isNonredouble(): ?bool
    {
        return $this->nonredouble;
    }

    public function setNonredouble(?bool $nonredouble): static
    {
        $this->nonredouble = $nonredouble;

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

    public function getOrientations(): ?string
    {
        return $this->orientations;
    }

    public function setOrientations(?string $orientations): static
    {
        $this->orientations = $orientations;

        return $this;
    }

    public function getStatut(): ?string
    {
        return $this->statut;
    }

    public function setStatut(?string $statut): static
    {
        $this->statut = $statut;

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

    public function isRed(): ?bool
    {
        return $this->red;
    }

    public function setRed(?bool $red): static
    {
        $this->red = $red;

        return $this;
    }

    public function getNat(): ?string
    {
        return $this->nat;
    }

    public function setNat(?string $nat): static
    {
        $this->nat = $nat;

        return $this;
    }

    public function isNerouble(): ?bool
    {
        return $this->nerouble;
    }

    public function setNerouble(?bool $nerouble): static
    {
        $this->nerouble = $nerouble;

        return $this;
    }

    public function isNred(): ?bool
    {
        return $this->nred;
    }

    public function setNred(?bool $nred): static
    {
        $this->nred = $nred;

        return $this;
    }

    public function getModulationsins(): ?string
    {
        return $this->modulationsins;
    }

    public function setModulationsins(?string $modulationsins): static
    {
        $this->modulationsins = $modulationsins;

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

    public function getNfactins(): ?string
    {
        return $this->nfactins;
    }

    public function setNfactins(?string $nfactins): static
    {
        $this->nfactins = $nfactins;

        return $this;
    }

    public function getEcheancej(): ?int
    {
        return $this->echeancej;
    }

    public function setEcheancej(?int $echeancej): static
    {
        $this->echeancej = $echeancej;

        return $this;
    }

    public function getEcheancef(): ?int
    {
        return $this->echeancef;
    }

    public function setEcheancef(?int $echeancef): static
    {
        $this->echeancef = $echeancef;

        return $this;
    }

    public function getEcheancem(): ?int
    {
        return $this->echeancem;
    }

    public function setEcheancem(?int $echeancem): static
    {
        $this->echeancem = $echeancem;

        return $this;
    }

    public function getEcheancea(): ?int
    {
        return $this->echeancea;
    }

    public function setEcheancea(?int $echeancea): static
    {
        $this->echeancea = $echeancea;

        return $this;
    }

    public function getEcheancemai(): ?int
    {
        return $this->echeancemai;
    }

    public function setEcheancemai(?int $echeancemai): static
    {
        $this->echeancemai = $echeancemai;

        return $this;
    }

    public function getEcheancejuin(): ?int
    {
        return $this->echeancejuin;
    }

    public function setEcheancejuin(?int $echeancejuin): static
    {
        $this->echeancejuin = $echeancejuin;

        return $this;
    }

    public function getEcheancejuill(): ?int
    {
        return $this->echeancejuill;
    }

    public function setEcheancejuill(?int $echeancejuill): static
    {
        $this->echeancejuill = $echeancejuill;

        return $this;
    }

    public function getEcheanceaout(): ?int
    {
        return $this->echeanceaout;
    }

    public function setEcheanceaout(?int $echeanceaout): static
    {
        $this->echeanceaout = $echeanceaout;

        return $this;
    }

    public function getEcheancesept(): ?int
    {
        return $this->echeancesept;
    }

    public function setEcheancesept(?int $echeancesept): static
    {
        $this->echeancesept = $echeancesept;

        return $this;
    }

    public function getEcheanceoct(): ?int
    {
        return $this->echeanceoct;
    }

    public function setEcheanceoct(?int $echeanceoct): static
    {
        $this->echeanceoct = $echeanceoct;

        return $this;
    }

    public function getEcheancenov(): ?int
    {
        return $this->echeancenov;
    }

    public function setEcheancenov(?int $echeancenov): static
    {
        $this->echeancenov = $echeancenov;

        return $this;
    }

    public function getEcheancedec(): ?int
    {
        return $this->echeancedec;
    }

    public function setEcheancedec(?int $echeancedec): static
    {
        $this->echeancedec = $echeancedec;

        return $this;
    }

    public function getPourcentage(): ?float
    {
        return $this->pourcentage;
    }

    public function setPourcentage(?float $pourcentage): static
    {
        $this->pourcentage = $pourcentage;

        return $this;
    }

    public function getMtremise(): ?int
    {
        return $this->mtremise;
    }

    public function setMtremise(?int $mtremise): static
    {
        $this->mtremise = $mtremise;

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

    public function getMtreduction(): ?int
    {
        return $this->mtreduction;
    }

    public function setMtreduction(?int $mtreduction): static
    {
        $this->mtreduction = $mtreduction;

        return $this;
    }

    public function getTotmt(): ?int
    {
        return $this->totmt;
    }

    public function setTotmt(?int $totmt): static
    {
        $this->totmt = $totmt;

        return $this;
    }

    public function getSignataire(): ?string
    {
        return $this->signataire;
    }

    public function setSignataire(?string $signataire): static
    {
        $this->signataire = $signataire;

        return $this;
    }

    public function isPhoto(): ?bool
    {
        return $this->photo;
    }

    public function setPhoto(?bool $photo): static
    {
        $this->photo = $photo;

        return $this;
    }

    public function isExtrait(): ?bool
    {
        return $this->extrait;
    }

    public function setExtrait(?bool $extrait): static
    {
        $this->extrait = $extrait;

        return $this;
    }

    public function getCodedepart(): ?string
    {
        return $this->codedepart;
    }

    public function setCodedepart(?string $codedepart): static
    {
        $this->codedepart = $codedepart;

        return $this;
    }

    public function getCodecpteinscription(): ?int
    {
        return $this->codecpteinscription;
    }

    public function setCodecpteinscription(?int $codecpteinscription): static
    {
        $this->codecpteinscription = $codecpteinscription;

        return $this;
    }

    public function getFraistage(): ?int
    {
        return $this->fraistage;
    }

    public function setFraistage(?int $fraistage): static
    {
        $this->fraistage = $fraistage;

        return $this;
    }

    public function getFraisannexe(): ?int
    {
        return $this->fraisannexe;
    }

    public function setFraisannexe(?int $fraisannexe): static
    {
        $this->fraisannexe = $fraisannexe;

        return $this;
    }

    public function getMontantscolarite(): ?int
    {
        return $this->montantscolarite;
    }

    public function setMontantscolarite(?int $montantscolarite): static
    {
        $this->montantscolarite = $montantscolarite;

        return $this;
    }

    public function getMontinscription(): ?int
    {
        return $this->montinscription;
    }

    public function setMontinscription(?int $montinscription): static
    {
        $this->montinscription = $montinscription;

        return $this;
    }

    public function getCompteclient(): ?string
    {
        return $this->compteclient;
    }

    public function setCompteclient(?string $compteclient): static
    {
        $this->compteclient = $compteclient;

        return $this;
    }

    public function getMtclient(): ?int
    {
        return $this->mtclient;
    }

    public function setMtclient(?int $mtclient): static
    {
        $this->mtclient = $mtclient;

        return $this;
    }

    public function getAnnevaliunit(): ?string
    {
        return $this->annevaliunit;
    }

    public function setAnnevaliunit(?string $annevaliunit): static
    {
        $this->annevaliunit = $annevaliunit;

        return $this;
    }

    public function getAutoinscrire(): ?string
    {
        return $this->autoinscrire;
    }

    public function setAutoinscrire(?string $autoinscrire): static
    {
        $this->autoinscrire = $autoinscrire;

        return $this;
    }

    public function getSoldeant(): ?int
    {
        return $this->soldeant;
    }

    public function setSoldeant(?int $soldeant): static
    {
        $this->soldeant = $soldeant;

        return $this;
    }

    public function isValidersoldant(): ?bool
    {
        return $this->validersoldant;
    }

    public function setValidersoldant(?bool $validersoldant): static
    {
        $this->validersoldant = $validersoldant;

        return $this;
    }

    public function getTotpayecheance(): ?int
    {
        return $this->totpayecheance;
    }

    public function setTotpayecheance(?int $totpayecheance): static
    {
        $this->totpayecheance = $totpayecheance;

        return $this;
    }

    public function getAutoriserremisepar(): ?string
    {
        return $this->autoriserremisepar;
    }

    public function setAutoriserremisepar(?string $autoriserremisepar): static
    {
        $this->autoriserremisepar = $autoriserremisepar;

        return $this;
    }

    public function isFrais1(): ?bool
    {
        return $this->frais1;
    }

    public function setFrais1(?bool $frais1): static
    {
        $this->frais1 = $frais1;

        return $this;
    }

    public function isFrais2(): ?bool
    {
        return $this->frais2;
    }

    public function setFrais2(?bool $frais2): static
    {
        $this->frais2 = $frais2;

        return $this;
    }

    public function getCodecptescolaire(): ?int
    {
        return $this->codecptescolaire;
    }

    public function setCodecptescolaire(?int $codecptescolaire): static
    {
        $this->codecptescolaire = $codecptescolaire;

        return $this;
    }

    public function getCodecpteclass(): ?int
    {
        return $this->codecpteclass;
    }

    public function setCodecpteclass(?int $codecpteclass): static
    {
        $this->codecpteclass = $codecpteclass;

        return $this;
    }

    public function getType(): ?string
    {
        return $this->type;
    }

    public function setType(?string $type): static
    {
        $this->type = $type;

        return $this;
    }

    public function isRame(): ?bool
    {
        return $this->rame;
    }

    public function setRame(?bool $rame): static
    {
        $this->rame = $rame;

        return $this;
    }

    public function getFonctsignataire(): ?string
    {
        return $this->fonctsignataire;
    }

    public function setFonctsignataire(?string $fonctsignataire): static
    {
        $this->fonctsignataire = $fonctsignataire;

        return $this;
    }

    public function isPcmsrs(): ?bool
    {
        return $this->pcmsrs;
    }

    public function setPcmsrs(?bool $pcmsrs): static
    {
        $this->pcmsrs = $pcmsrs;

        return $this;
    }

    public function isPciua(): ?bool
    {
        return $this->pciua;
    }

    public function setPciua(?bool $pciua): static
    {
        $this->pciua = $pciua;

        return $this;
    }

    public function getSepare(): ?int
    {
        return $this->separe;
    }

    public function setSepare(?int $separe): static
    {
        $this->separe = $separe;

        return $this;
    }

    public function getSoussigner(): ?string
    {
        return $this->soussigner;
    }

    public function setSoussigner(?string $soussigner): static
    {
        $this->soussigner = $soussigner;

        return $this;
    }

    public function getOperateurinscription(): ?string
    {
        return $this->operateurinscription;
    }

    public function setOperateurinscription(?string $operateurinscription): static
    {
        $this->operateurinscription = $operateurinscription;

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

    public function getMtdeces(): ?int
    {
        return $this->mtdeces;
    }

    public function setMtdeces(?int $mtdeces): static
    {
        $this->mtdeces = $mtdeces;

        return $this;
    }

    public function getMtreductionapres(): ?int
    {
        return $this->mtreductionapres;
    }

    public function setMtreductionapres(?int $mtreductionapres): static
    {
        $this->mtreductionapres = $mtreductionapres;

        return $this;
    }

    public function getMtabandon(): ?int
    {
        return $this->mtabandon;
    }

    public function setMtabandon(?int $mtabandon): static
    {
        $this->mtabandon = $mtabandon;

        return $this;
    }

    public function getPertesurcreant(): ?string
    {
        return $this->pertesurcreant;
    }

    public function setPertesurcreant(?string $pertesurcreant): static
    {
        $this->pertesurcreant = $pertesurcreant;

        return $this;
    }

    public function getLibdepart(): ?string
    {
        return $this->libdepart;
    }

    public function setLibdepart(?string $libdepart): static
    {
        $this->libdepart = $libdepart;

        return $this;
    }

    public function getPureprisematiere(): ?int
    {
        return $this->pureprisematiere;
    }

    public function setPureprisematiere(?int $pureprisematiere): static
    {
        $this->pureprisematiere = $pureprisematiere;

        return $this;
    }

    public function getMtrepmatiere(): ?int
    {
        return $this->mtrepmatiere;
    }

    public function setMtrepmatiere(?int $mtrepmatiere): static
    {
        $this->mtrepmatiere = $mtrepmatiere;

        return $this;
    }

    public function getNbrmatiere(): ?int
    {
        return $this->nbrmatiere;
    }

    public function setNbrmatiere(?int $nbrmatiere): static
    {
        $this->nbrmatiere = $nbrmatiere;

        return $this;
    }

    public function getMontantsotra(): ?int
    {
        return $this->montantsotra;
    }

    public function setMontantsotra(?int $montantsotra): static
    {
        $this->montantsotra = $montantsotra;

        return $this;
    }

    public function getSoldesotra(): ?int
    {
        return $this->soldesotra;
    }

    public function setSoldesotra(?int $soldesotra): static
    {
        $this->soldesotra = $soldesotra;

        return $this;
    }

    public function getDatesotra(): ?\DateTimeInterface
    {
        return $this->datesotra;
    }

    public function setDatesotra(?\DateTimeInterface $datesotra): static
    {
        $this->datesotra = $datesotra;

        return $this;
    }

    public function getMtlogements(): ?int
    {
        return $this->mtlogements;
    }

    public function setMtlogements(?int $mtlogements): static
    {
        $this->mtlogements = $mtlogements;

        return $this;
    }

    public function getMttransport(): ?int
    {
        return $this->mttransport;
    }

    public function setMttransport(?int $mttransport): static
    {
        $this->mttransport = $mttransport;

        return $this;
    }

    public function isVtrans(): ?bool
    {
        return $this->vtrans;
    }

    public function setVtrans(?bool $vtrans): static
    {
        $this->vtrans = $vtrans;

        return $this;
    }

    public function getGvlogement(): ?string
    {
        return $this->gvlogement;
    }

    public function setGvlogement(string $gvlogement): static
    {
        $this->gvlogement = $gvlogement;

        return $this;
    }

    public function isVlogemt(): ?bool
    {
        return $this->vlogemt;
    }

    public function setVlogemt(?bool $vlogemt): static
    {
        $this->vlogemt = $vlogemt;

        return $this;
    }

    public function isVlogtrans(): ?bool
    {
        return $this->vlogtrans;
    }

    public function setVlogtrans(?bool $vlogtrans): static
    {
        $this->vlogtrans = $vlogtrans;

        return $this;
    }

    public function getMttotsotra(): ?int
    {
        return $this->mttotsotra;
    }

    public function setMttotsotra(?int $mttotsotra): static
    {
        $this->mttotsotra = $mttotsotra;

        return $this;
    }

    public function isNonoriente(): ?bool
    {
        return $this->nonoriente;
    }

    public function setNonoriente(?bool $nonoriente): static
    {
        $this->nonoriente = $nonoriente;

        return $this;
    }

    public function isEnattenteaffect(): ?bool
    {
        return $this->enattenteaffect;
    }

    public function setEnattenteaffect(?bool $enattenteaffect): static
    {
        $this->enattenteaffect = $enattenteaffect;

        return $this;
    }

    public function isReaffecte(): ?bool
    {
        return $this->reaffecte;
    }

    public function setReaffecte(?bool $reaffecte): static
    {
        $this->reaffecte = $reaffecte;

        return $this;
    }

    public function isInscriptionprovisoire(): ?bool
    {
        return $this->inscriptionprovisoire;
    }

    public function setInscriptionprovisoire(?bool $inscriptionprovisoire): static
    {
        $this->inscriptionprovisoire = $inscriptionprovisoire;

        return $this;
    }

    public function getSoldenegatif(): ?int
    {
        return $this->soldenegatif;
    }

    public function setSoldenegatif(?int $soldenegatif): static
    {
        $this->soldenegatif = $soldenegatif;

        return $this;
    }

    public function getAuteurmotif(): ?string
    {
        return $this->auteurmotif;
    }

    public function setAuteurmotif(?string $auteurmotif): static
    {
        $this->auteurmotif = $auteurmotif;

        return $this;
    }

    public function getDatemotif(): ?\DateTimeInterface
    {
        return $this->datemotif;
    }

    public function setDatemotif(?\DateTimeInterface $datemotif): static
    {
        $this->datemotif = $datemotif;

        return $this;
    }

    public function getHeuremotif(): ?\DateTimeInterface
    {
        return $this->heuremotif;
    }

    public function setHeuremotif(?\DateTimeInterface $heuremotif): static
    {
        $this->heuremotif = $heuremotif;

        return $this;
    }

    public function getCodeannereprise(): ?string
    {
        return $this->codeannereprise;
    }

    public function setCodeannereprise(?string $codeannereprise): static
    {
        $this->codeannereprise = $codeannereprise;

        return $this;
    }

    public function getCodeclassreprise(): ?string
    {
        return $this->codeclassreprise;
    }

    public function setCodeclassreprise(?string $codeclassreprise): static
    {
        $this->codeclassreprise = $codeclassreprise;

        return $this;
    }

    public function isDoublereinscript(): ?bool
    {
        return $this->doublereinscript;
    }

    public function setDoublereinscript(?bool $doublereinscript): static
    {
        $this->doublereinscript = $doublereinscript;

        return $this;
    }

    public function getMtconvo(): ?int
    {
        return $this->mtconvo;
    }

    public function setMtconvo(?int $mtconvo): static
    {
        $this->mtconvo = $mtconvo;

        return $this;
    }

    public function getCumulmontant(): ?int
    {
        return $this->cumulmontant;
    }

    public function setCumulmontant(?int $cumulmontant): static
    {
        $this->cumulmontant = $cumulmontant;

        return $this;
    }

    public function getCumulsold(): ?int
    {
        return $this->cumulsold;
    }

    public function setCumulsold(?int $cumulsold): static
    {
        $this->cumulsold = $cumulsold;

        return $this;
    }

    public function getMtsoldeconvo(): ?int
    {
        return $this->mtsoldeconvo;
    }

    public function setMtsoldeconvo(?int $mtsoldeconvo): static
    {
        $this->mtsoldeconvo = $mtsoldeconvo;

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

    public function getDepartement(): ?string
    {
        return $this->departement;
    }

    public function setDepartement(?string $departement): static
    {
        $this->departement = $departement;

        return $this;
    }

    public function isSoutenance(): ?bool
    {
        return $this->soutenance;
    }

    public function setSoutenance(?bool $soutenance): static
    {
        $this->soutenance = $soutenance;

        return $this;
    }

    public function isDesister(): ?bool
    {
        return $this->desister;
    }

    public function setDesister(?bool $desister): static
    {
        $this->desister = $desister;

        return $this;
    }

    public function isFormationcontinuesoir(): ?bool
    {
        return $this->formationcontinuesoir;
    }

    public function setFormationcontinuesoir(?bool $formationcontinuesoir): static
    {
        $this->formationcontinuesoir = $formationcontinuesoir;

        return $this;
    }

    public function isFormatcontligne(): ?bool
    {
        return $this->formatcontligne;
    }

    public function setFormatcontligne(?bool $formatcontligne): static
    {
        $this->formatcontligne = $formatcontligne;

        return $this;
    }

    public function isEtudiantmilitaire(): ?bool
    {
        return $this->etudiantmilitaire;
    }

    public function setEtudiantmilitaire(?bool $etudiantmilitaire): static
    {
        $this->etudiantmilitaire = $etudiantmilitaire;

        return $this;
    }

    public function getAuteurajout(): ?string
    {
        return $this->auteurajout;
    }

    public function setAuteurajout(?string $auteurajout): static
    {
        $this->auteurajout = $auteurajout;

        return $this;
    }

    public function getDateajout(): ?\DateTimeInterface
    {
        return $this->dateajout;
    }

    public function setDateajout(?\DateTimeInterface $dateajout): static
    {
        $this->dateajout = $dateajout;

        return $this;
    }

    public function getHeureajout(): ?\DateTimeInterface
    {
        return $this->heureajout;
    }

    public function setHeureajout(?\DateTimeInterface $heureajout): static
    {
        $this->heureajout = $heureajout;

        return $this;
    }

    public function isOrienteing(): ?bool
    {
        return $this->orienteing;
    }

    public function setOrienteing(?bool $orienteing): static
    {
        $this->orienteing = $orienteing;

        return $this;
    }

    public function getFilieres(): ?Filiere
    {
        return $this->filieres;
    }

    public function setFilieres(?Filiere $filieres): static
    {
        $this->filieres = $filieres;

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
    
    public function getCodegroupclass(): ?string
    {
        return $this->codegroupclass;
    }

    public function setCodegroupclass(?string $codegroupclass): static
    {
        $this->codegroupclass = $codegroupclass;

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

    public function getModalites(): ?string
    {
        return $this->modalites;
    }

    public function setModalites(?string $modalites): static
    {
        $this->modalites = $modalites;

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
