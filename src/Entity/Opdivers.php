<?php

namespace App\Entity;

use App\Repository\OpdiversRepository;
use Doctrine\DBAL\Types\Types;
use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity(repositoryClass: OpdiversRepository::class)]
class Opdivers extends EntityBase

{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\Column(length: 255, nullable: true)]
    private ?string $prenom = null;

    #[ORM\Column(length: 255, nullable: true)]
    private ?string $nom = null;

    #[ORM\Column(type: Types::DECIMAL, precision: 10, scale: 2, nullable: true)]
    private ?string $montantverse = null;

    #[ORM\Column(length: 255, nullable: true)]
    private ?string $codclass = null;

    #[ORM\Column(length: 255, nullable: true)]
    private ?string $numrecu = null;

    #[ORM\Column(nullable: true)]
    private ?bool $cheque = null;

    #[ORM\Column(nullable: true)]
    private ?bool $espece = null;

    #[ORM\Column(length: 255, nullable: true)]
    private ?string $numcheque = null;

    #[ORM\Column(length: 255, nullable: true)]
    private ?string $banque = null;

    #[ORM\Column(nullable: true)]
    private ?bool $virement = null;

    #[ORM\Column(nullable: true)]
    private ?bool $autre = null;

    #[ORM\Column(type: Types::DECIMAL, precision: 10, scale: 2, nullable: true)]
    private ?string $mtcheque = null;

    #[ORM\Column(type: Types::DECIMAL, precision: 10, scale: 2, nullable: true)]
    private ?string $mtespece = null;

    #[ORM\Column(type: Types::DECIMAL, precision: 10, scale: 2, nullable: true)]
    private ?string $mtvirement = null;

    #[ORM\Column(type: Types::DECIMAL, precision: 10, scale: 2, nullable: true)]
    private ?string $mtautre = null;

    #[ORM\Column(nullable: true)]
    private ?int $numvirement = null;

    #[ORM\Column(length: 255, nullable: true)]
    private ?string $operateur = null;

    #[ORM\Column(nullable: true)]
    private ?bool $enresuppr = null;

    #[ORM\Column(nullable: true)]
    private ?bool $reajust = null;

    #[ORM\Column(type: Types::DECIMAL, precision: 10, scale: 2, nullable: true)]
    private ?string $fraisinscriptionp = null;

    #[ORM\Column(type: Types::DECIMAL, precision: 10, scale: 2, nullable: true)]
    private ?string $fraisannexe = null;

    #[ORM\Column(type: Types::DECIMAL, precision: 10, scale: 2, nullable: true)]
    private ?string $fraiscolarite = null;

    #[ORM\Column(length: 255, nullable: true)]
    private ?string $operateursuppr = null;

    #[ORM\Column(type: Types::TIME_MUTABLE, nullable: true)]
    private ?\DateTimeInterface $hs = null;

    #[ORM\Column(type: Types::DATE_MUTABLE, nullable: true)]
    private ?\DateTimeInterface $datemodif = null;

    #[ORM\Column(length: 255, nullable: true)]
    private ?string $objetsuppr = null;

    #[ORM\Column(nullable: true)]
    private ?bool $verification = null;

    #[ORM\Column(type: Types::DECIMAL, precision: 10, scale: 2, nullable: true)]
    private ?string $mtchequech = null;

    #[ORM\Column(type: Types::DECIMAL, precision: 10, scale: 2, nullable: true)]
    private ?string $mtespecech = null;

    #[ORM\Column(type: Types::DECIMAL, precision: 10, scale: 2, nullable: true)]
    private ?string $mtvirementch = null;

    #[ORM\Column(type: Types::DECIMAL, precision: 10, scale: 2, nullable: true)]
    private ?string $mtautrech = null;

    #[ORM\Column(nullable: true)]
    private ?int $numcomptecaisse = null;

    #[ORM\Column(nullable: true)]
    private ?int $numcptecheq = null;

    #[ORM\Column(nullable: true)]
    private ?int $numcptevire = null;

    #[ORM\Column(nullable: true)]
    private ?int $numcpteautr = null;

    #[ORM\Column(nullable: true)]
    private ?int $codeclasscolp = null;

    #[ORM\Column(type: Types::DECIMAL, precision: 10, scale: 2, nullable: true)]
    private ?string $montantinscription = null;

    #[ORM\Column(length: 255, nullable: true)]
    private ?string $comptecltp = null;

    #[ORM\Column(nullable: true)]
    private ?int $numcomptecaisses = null;

    #[ORM\Column(type: Types::DECIMAL, precision: 10, scale: 2, nullable: true)]
    private ?string $montantcaisse = null;

    #[ORM\Column(nullable: true)]
    private ?int $codeimpot = null;

    #[ORM\Column(type: Types::DECIMAL, precision: 10, scale: 2, nullable: true)]
    private ?string $mtimpaye = null;

    #[ORM\Column(length: 255, nullable: true)]
    private ?string $opimpaye = null;

    #[ORM\Column(length: 255, nullable: true)]
    private ?string $mtlettre = null;

    #[ORM\Column(type: Types::DECIMAL, precision: 10, scale: 2, nullable: true)]
    private ?string $mtimpot = null;

    #[ORM\Column(type: Types::DECIMAL, precision: 10, scale: 2, nullable: true)]
    private ?string $mtimpayech = null;

    #[ORM\Column(length: 255, nullable: true)]
    private ?string $opimpye = null;

    #[ORM\Column(type: Types::DATE_MUTABLE, nullable: true)]
    private ?\DateTimeInterface $dateimpaye = null;

    #[ORM\Column(type: Types::DECIMAL, precision: 10, scale: 2, nullable: true)]
    private ?string $mtmontant = null;

    #[ORM\Column(nullable: true)]
    private ?int $compteclient = null;

    #[ORM\Column(nullable: true)]
    private ?int $comptecaisse = null;

    #[ORM\Column(length: 255, nullable: true)]
    private ?string $anneescolaire = null;

    #[ORM\Column(length: 255, nullable: true)]
    private ?string $libelleop = null;

    #[ORM\Column(length: 255, nullable: true)]
    private ?string $identetud = null;

    #[ORM\Column(length: 255, nullable: true)]
    private ?string $matetud = null;

    #[ORM\Column(nullable: true)]
    private ?int $ordmois = null;

    #[ORM\Column(length: 255, nullable: true)]
    private ?string $codtranchmois = null;

    #[ORM\Column(type: Types::DATE_MUTABLE, nullable: true)]
    private ?\DateTimeInterface $dates = null;

    #[ORM\Column(nullable: true)]
    private ?int $siteiua = null;

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getPrenom(): ?string
    {
        return $this->prenom;
    }

    public function setPrenom(?string $prenom): static
    {
        $this->prenom = $prenom;

        return $this;
    }

    public function getNom(): ?string
    {
        return $this->nom;
    }

    public function setNom(?string $nom): static
    {
        $this->nom = $nom;

        return $this;
    }

    public function getMontantverse(): ?string
    {
        return $this->montantverse;
    }

    public function setMontantverse(?string $montantverse): static
    {
        $this->montantverse = $montantverse;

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

    public function getNumrecu(): ?string
    {
        return $this->numrecu;
    }

    public function setNumrecu(?string $numrecu): static
    {
        $this->numrecu = $numrecu;

        return $this;
    }

    public function isCheque(): ?bool
    {
        return $this->cheque;
    }

    public function setCheque(?bool $cheque): static
    {
        $this->cheque = $cheque;

        return $this;
    }

    public function isEspece(): ?bool
    {
        return $this->espece;
    }

    public function setEspece(?bool $espece): static
    {
        $this->espece = $espece;

        return $this;
    }

    public function getNumcheque(): ?string
    {
        return $this->numcheque;
    }

    public function setNumcheque(?string $numcheque): static
    {
        $this->numcheque = $numcheque;

        return $this;
    }

    public function getBanque(): ?string
    {
        return $this->banque;
    }

    public function setBanque(?string $banque): static
    {
        $this->banque = $banque;

        return $this;
    }

    public function isVirement(): ?bool
    {
        return $this->virement;
    }

    public function setVirement(?bool $virement): static
    {
        $this->virement = $virement;

        return $this;
    }

    public function isAutre(): ?bool
    {
        return $this->autre;
    }

    public function setAutre(?bool $autre): static
    {
        $this->autre = $autre;

        return $this;
    }

    public function getMtcheque(): ?string
    {
        return $this->mtcheque;
    }

    public function setMtcheque(?string $mtcheque): static
    {
        $this->mtcheque = $mtcheque;

        return $this;
    }

    public function getMtespece(): ?string
    {
        return $this->mtespece;
    }

    public function setMtespece(?string $mtespece): static
    {
        $this->mtespece = $mtespece;

        return $this;
    }

    public function getMtvirement(): ?string
    {
        return $this->mtvirement;
    }

    public function setMtvirement(?string $mtvirement): static
    {
        $this->mtvirement = $mtvirement;

        return $this;
    }

    public function getMtautre(): ?string
    {
        return $this->mtautre;
    }

    public function setMtautre(?string $mtautre): static
    {
        $this->mtautre = $mtautre;

        return $this;
    }

    public function getNumvirement(): ?int
    {
        return $this->numvirement;
    }

    public function setNumvirement(?int $numvirement): static
    {
        $this->numvirement = $numvirement;

        return $this;
    }

    public function getOperateur(): ?string
    {
        return $this->operateur;
    }

    public function setOperateur(?string $operateur): static
    {
        $this->operateur = $operateur;

        return $this;
    }

    public function isEnresuppr(): ?bool
    {
        return $this->enresuppr;
    }

    public function setEnresuppr(?bool $enresuppr): static
    {
        $this->enresuppr = $enresuppr;

        return $this;
    }

    public function isReajust(): ?bool
    {
        return $this->reajust;
    }

    public function setReajust(?bool $reajust): static
    {
        $this->reajust = $reajust;

        return $this;
    }

    public function getFraisinscriptionp(): ?string
    {
        return $this->fraisinscriptionp;
    }

    public function setFraisinscriptionp(?string $fraisinscriptionp): static
    {
        $this->fraisinscriptionp = $fraisinscriptionp;

        return $this;
    }

    public function getFraisannexe(): ?string
    {
        return $this->fraisannexe;
    }

    public function setFraisannexe(?string $fraisannexe): static
    {
        $this->fraisannexe = $fraisannexe;

        return $this;
    }

    public function getFraiscolarite(): ?string
    {
        return $this->fraiscolarite;
    }

    public function setFraiscolarite(?string $fraiscolarite): static
    {
        $this->fraiscolarite = $fraiscolarite;

        return $this;
    }

    public function getOperateursuppr(): ?string
    {
        return $this->operateursuppr;
    }

    public function setOperateursuppr(?string $operateursuppr): static
    {
        $this->operateursuppr = $operateursuppr;

        return $this;
    }

    public function getHs(): ?\DateTimeInterface
    {
        return $this->hs;
    }

    public function setHs(?\DateTimeInterface $hs): static
    {
        $this->hs = $hs;

        return $this;
    }

    public function getDatemodif(): ?\DateTimeInterface
    {
        return $this->datemodif;
    }

    public function setDatemodif(?\DateTimeInterface $datemodif): static
    {
        $this->datemodif = $datemodif;

        return $this;
    }

    public function getObjetsuppr(): ?string
    {
        return $this->objetsuppr;
    }

    public function setObjetsuppr(?string $objetsuppr): static
    {
        $this->objetsuppr = $objetsuppr;

        return $this;
    }

    public function isVerification(): ?bool
    {
        return $this->verification;
    }

    public function setVerification(?bool $verification): static
    {
        $this->verification = $verification;

        return $this;
    }

    public function getMtchequech(): ?string
    {
        return $this->mtchequech;
    }

    public function setMtchequech(?string $mtchequech): static
    {
        $this->mtchequech = $mtchequech;

        return $this;
    }

    public function getMtespecech(): ?string
    {
        return $this->mtespecech;
    }

    public function setMtespecech(?string $mtespecech): static
    {
        $this->mtespecech = $mtespecech;

        return $this;
    }

    public function getMtvirementch(): ?string
    {
        return $this->mtvirementch;
    }

    public function setMtvirementch(?string $mtvirementch): static
    {
        $this->mtvirementch = $mtvirementch;

        return $this;
    }

    public function getMtautrech(): ?string
    {
        return $this->mtautrech;
    }

    public function setMtautrech(?string $mtautrech): static
    {
        $this->mtautrech = $mtautrech;

        return $this;
    }

    public function getNumcomptecaisse(): ?int
    {
        return $this->numcomptecaisse;
    }

    public function setNumcomptecaisse(?int $numcomptecaisse): static
    {
        $this->numcomptecaisse = $numcomptecaisse;

        return $this;
    }

    public function getNumcptecheq(): ?int
    {
        return $this->numcptecheq;
    }

    public function setNumcptecheq(?int $numcptecheq): static
    {
        $this->numcptecheq = $numcptecheq;

        return $this;
    }

    public function getNumcptevire(): ?int
    {
        return $this->numcptevire;
    }

    public function setNumcptevire(?int $numcptevire): static
    {
        $this->numcptevire = $numcptevire;

        return $this;
    }

    public function getNumcpteautr(): ?int
    {
        return $this->numcpteautr;
    }

    public function setNumcpteautr(?int $numcpteautr): static
    {
        $this->numcpteautr = $numcpteautr;

        return $this;
    }

    public function getCodeclasscolp(): ?int
    {
        return $this->codeclasscolp;
    }

    public function setCodeclasscolp(?int $codeclasscolp): static
    {
        $this->codeclasscolp = $codeclasscolp;

        return $this;
    }

    public function getMontantinscription(): ?string
    {
        return $this->montantinscription;
    }

    public function setMontantinscription(?string $montantinscription): static
    {
        $this->montantinscription = $montantinscription;

        return $this;
    }

    public function getComptecltp(): ?string
    {
        return $this->comptecltp;
    }

    public function setComptecltp(?string $comptecltp): static
    {
        $this->comptecltp = $comptecltp;

        return $this;
    }

    public function getNumcomptecaisses(): ?int
    {
        return $this->numcomptecaisses;
    }

    public function setNumcomptecaisses(?int $numcomptecaisses): static
    {
        $this->numcomptecaisses = $numcomptecaisses;

        return $this;
    }

    public function getMontantcaisse(): ?string
    {
        return $this->montantcaisse;
    }

    public function setMontantcaisse(?string $montantcaisse): static
    {
        $this->montantcaisse = $montantcaisse;

        return $this;
    }

    public function getCodeimpot(): ?int
    {
        return $this->codeimpot;
    }

    public function setCodeimpot(?int $codeimpot): static
    {
        $this->codeimpot = $codeimpot;

        return $this;
    }

    public function getMtimpaye(): ?string
    {
        return $this->mtimpaye;
    }

    public function setMtimpaye(?string $mtimpaye): static
    {
        $this->mtimpaye = $mtimpaye;

        return $this;
    }

    public function getOpimpaye(): ?string
    {
        return $this->opimpaye;
    }

    public function setOpimpaye(?string $opimpaye): static
    {
        $this->opimpaye = $opimpaye;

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

    public function getMtimpot(): ?string
    {
        return $this->mtimpot;
    }

    public function setMtimpot(?string $mtimpot): static
    {
        $this->mtimpot = $mtimpot;

        return $this;
    }

    public function getMtimpayech(): ?string
    {
        return $this->mtimpayech;
    }

    public function setMtimpayech(?string $mtimpayech): static
    {
        $this->mtimpayech = $mtimpayech;

        return $this;
    }

    public function getOpimpye(): ?string
    {
        return $this->opimpye;
    }

    public function setOpimpye(?string $opimpye): static
    {
        $this->opimpye = $opimpye;

        return $this;
    }

    public function getDateimpaye(): ?\DateTimeInterface
    {
        return $this->dateimpaye;
    }

    public function setDateimpaye(?\DateTimeInterface $dateimpaye): static
    {
        $this->dateimpaye = $dateimpaye;

        return $this;
    }

    public function getMtmontant(): ?string
    {
        return $this->mtmontant;
    }

    public function setMtmontant(?string $mtmontant): static
    {
        $this->mtmontant = $mtmontant;

        return $this;
    }

    public function getCompteclient(): ?int
    {
        return $this->compteclient;
    }

    public function setCompteclient(?int $compteclient): static
    {
        $this->compteclient = $compteclient;

        return $this;
    }

    public function getComptecaisse(): ?int
    {
        return $this->comptecaisse;
    }

    public function setComptecaisse(?int $comptecaisse): static
    {
        $this->comptecaisse = $comptecaisse;

        return $this;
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
    public function to_string(): string
    {
        return $this->anneescolaire;
    }

    public function getLibelleop(): ?string
    {
        return $this->libelleop;
    }

    public function setLibelleop(?string $libelleop): static
    {
        $this->libelleop = $libelleop;

        return $this;
    }

    public function getIdentetud(): ?string
    {
        return $this->identetud;
    }

    public function setIdentetud(?string $identetud): static
    {
        $this->identetud = $identetud;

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

    public function getOrdmois(): ?int
    {
        return $this->ordmois;
    }

    public function setOrdmois(?int $ordmois): static
    {
        $this->ordmois = $ordmois;

        return $this;
    }

    public function getCodtranchmois(): ?string
    {
        return $this->codtranchmois;
    }

    public function setCodtranchmois(?string $codtranchmois): static
    {
        $this->codtranchmois = $codtranchmois;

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
