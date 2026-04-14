<?php

namespace App\Entity;

use App\Repository\PaiementsotraRepository;
use Doctrine\DBAL\Types\Types;
use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity(repositoryClass: PaiementsotraRepository::class)]
class Paiementsotra
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\Column(length: 255, nullable: true)]
    private ?string $codannescolaire = null;

    #[ORM\Column(length: 255, nullable: true)]
    private ?string $matetud = null;

    #[ORM\Column(nullable: true)]
    private ?int $ordmois = null;

    #[ORM\Column(length: 255, nullable: true)]
    private ?string $codtranchmois = null;

    #[ORM\Column(type: Types::DECIMAL, precision: 10, scale: 2, nullable: true)]
    private ?string $montantverse = null;

    #[ORM\Column(length: 255, nullable: true)]
    private ?string $coderecu = null;

    #[ORM\Column(type: Types::DATE_MUTABLE, nullable: true)]
    private ?\DateTimeInterface $datepaiement = null;

    #[ORM\Column(length: 255, nullable: true)]
    private ?string $codclass = null;

    #[ORM\Column(length: 255, nullable: true)]
    private ?string $numrecu = null;

    #[ORM\Column(length: 255, nullable: true)]
    private ?string $identetud = null;

    #[ORM\Column]
    private ?bool $cheque = null;

    #[ORM\Column]
    private ?bool $espece = null;

    #[ORM\Column(length: 255, nullable: true)]
    private ?string $enreglmt = null;

    #[ORM\Column(length: 255, nullable: true)]
    private ?string $numcheque = null;

    #[ORM\Column]
    private ?bool $banque = null;

    #[ORM\Column]
    private ?bool $autres = null;

    #[ORM\Column(type: Types::DECIMAL, precision: 10, scale: 2, nullable: true)]
    private ?string $mtcheque = null;

    #[ORM\Column(type: Types::DECIMAL, precision: 10, scale: 2, nullable: true)]
    private ?string $mtespece = null;

    #[ORM\Column(type: Types::DECIMAL, precision: 10, scale: 2, nullable: true)]
    private ?string $mtvirement = null;

    #[ORM\Column(type: Types::DECIMAL, precision: 10, scale: 2, nullable: true)]
    private ?string $mtautres = null;

    #[ORM\Column(length: 255, nullable: true)]
    private ?string $nuvirement = null;

    #[ORM\Column(length: 255, nullable: true)]
    private ?string $operateur = null;

    #[ORM\Column]
    private ?bool $reajust = null;

    #[ORM\Column(type: Types::DECIMAL, precision: 10, scale: 2, nullable: true)]
    private ?string $fraisinscriptionp = null;

    #[ORM\Column(type: Types::DECIMAL, precision: 10, scale: 2, nullable: true)]
    private ?string $fraisannesp = null;

    #[ORM\Column(type: Types::DECIMAL, precision: 10, scale: 2, nullable: true)]
    private ?string $fraisscolarite = null;

    #[ORM\Column(length: 255, nullable: true)]
    private ?string $operateursuppr = null;

    #[ORM\Column(type: Types::DATETIME_MUTABLE, nullable: true)]
    private ?\DateTimeInterface $hs = null;

    #[ORM\Column(type: Types::DATE_MUTABLE, nullable: true)]
    private ?\DateTimeInterface $datemodif = null;

    #[ORM\Column(length: 255, nullable: true)]
    private ?string $objetsuppr = null;

    #[ORM\Column]
    private ?bool $verification = null;

    #[ORM\Column(type: Types::DECIMAL, precision: 10, scale: 2, nullable: true)]
    private ?string $mtchequech = null;

    #[ORM\Column(type: Types::DECIMAL, precision: 10, scale: 2, nullable: true)]
    private ?string $mtespecech = null;

    #[ORM\Column(type: Types::DECIMAL, precision: 10, scale: 2, nullable: true)]
    private ?string $mtvirementch = null;

    #[ORM\Column(type: Types::DECIMAL, precision: 10, scale: 2, nullable: true)]
    private ?string $mtautrech = null;

    #[ORM\Column(length: 255, nullable: true)]
    private ?string $numcptecaisse = null;

    #[ORM\Column(length: 255, nullable: true)]
    private ?string $numcptecheq = null;

    #[ORM\Column(length: 255, nullable: true)]
    private ?string $numcptevire = null;

    #[ORM\Column(length: 255, nullable: true)]
    private ?string $numcpteautr = null;

    #[ORM\Column(length: 255, nullable: true)]
    private ?string $codclasscollp = null;

    #[ORM\Column(type: Types::DECIMAL, precision: 10, scale: 2, nullable: true)]
    private ?string $montantinscriptp = null;

    #[ORM\Column(length: 255, nullable: true)]
    private ?string $comptecltp = null;

    #[ORM\Column(length: 255, nullable: true)]
    private ?string $nucomptecaisse = null;

    #[ORM\Column(type: Types::DECIMAL, precision: 10, scale: 2, nullable: true)]
    private ?string $montantcaisse = null;

    #[ORM\Column(length: 255, nullable: true)]
    private ?string $codeimpot = null;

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

    #[ORM\Column(type: Types::DATE_MUTABLE, nullable: true)]
    private ?\DateTimeInterface $dateimpaye = null;

    #[ORM\Column(length: 255, nullable: true)]
    private ?string $nometud = null;

    #[ORM\Column(length: 255, nullable: true)]
    private ?string $prenometud = null;

    #[ORM\Column(length: 255, nullable: true)]
    private ?string $codeniveau = null;

    #[ORM\Column]
    private ?bool $virement = null;

    #[ORM\Column(nullable: true)]
    private ?int $siteiua = null;

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getCodannescolaire(): ?string
    {
        return $this->codannescolaire;
    }

    public function setCodannescolaire(?string $codannescolaire): static
    {
        $this->codannescolaire = $codannescolaire;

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

    public function getMontantverse(): ?string
    {
        return $this->montantverse;
    }

    public function setMontantverse(?string $montantverse): static
    {
        $this->montantverse = $montantverse;

        return $this;
    }

    public function getCoderecu(): ?string
    {
        return $this->coderecu;
    }

    public function setCoderecu(?string $coderecu): static
    {
        $this->coderecu = $coderecu;

        return $this;
    }

    public function getDatepaiement(): ?\DateTimeInterface
    {
        return $this->datepaiement;
    }

    public function setDatepaiement(?\DateTimeInterface $datepaiement): static
    {
        $this->datepaiement = $datepaiement;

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

    public function getIdentetud(): ?string
    {
        return $this->identetud;
    }

    public function setIdentetud(?string $identetud): static
    {
        $this->identetud = $identetud;

        return $this;
    }

    public function isCheque(): ?bool
    {
        return $this->cheque;
    }

    public function setCheque(bool $cheque): static
    {
        $this->cheque = $cheque;

        return $this;
    }

    public function isEspece(): ?bool
    {
        return $this->espece;
    }

    public function setEspece(bool $espece): static
    {
        $this->espece = $espece;

        return $this;
    }

    public function getEnreglmt(): ?string
    {
        return $this->enreglmt;
    }

    public function setEnreglmt(?string $enreglmt): static
    {
        $this->enreglmt = $enreglmt;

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

    public function isBanque(): ?bool
    {
        return $this->banque;
    }

    public function setBanque(bool $banque): static
    {
        $this->banque = $banque;

        return $this;
    }

    public function isAutres(): ?bool
    {
        return $this->autres;
    }

    public function setAutres(bool $autres): static
    {
        $this->autres = $autres;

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

    public function getMtautres(): ?string
    {
        return $this->mtautres;
    }

    public function setMtautres(?string $mtautres): static
    {
        $this->mtautres = $mtautres;

        return $this;
    }

    public function getNuvirement(): ?string
    {
        return $this->nuvirement;
    }

    public function setNuvirement(?string $nuvirement): static
    {
        $this->nuvirement = $nuvirement;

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

    public function isReajust(): ?bool
    {
        return $this->reajust;
    }

    public function setReajust(bool $reajust): static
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

    public function getFraisannesp(): ?string
    {
        return $this->fraisannesp;
    }

    public function setFraisannesp(?string $fraisannesp): static
    {
        $this->fraisannesp = $fraisannesp;

        return $this;
    }

    public function getFraisscolarite(): ?string
    {
        return $this->fraisscolarite;
    }

    public function setFraisscolarite(?string $fraisscolarite): static
    {
        $this->fraisscolarite = $fraisscolarite;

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

    public function setVerification(bool $verification): static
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

    public function getNumcptecaisse(): ?string
    {
        return $this->numcptecaisse;
    }

    public function setNumcptecaisse(?string $numcptecaisse): static
    {
        $this->numcptecaisse = $numcptecaisse;

        return $this;
    }

    public function getNumcptecheq(): ?string
    {
        return $this->numcptecheq;
    }

    public function setNumcptecheq(?string $numcptecheq): static
    {
        $this->numcptecheq = $numcptecheq;

        return $this;
    }

    public function getNumcptevire(): ?string
    {
        return $this->numcptevire;
    }

    public function setNumcptevire(?string $numcptevire): static
    {
        $this->numcptevire = $numcptevire;

        return $this;
    }

    public function getNumcpteautr(): ?string
    {
        return $this->numcpteautr;
    }

    public function setNumcpteautr(?string $numcpteautr): static
    {
        $this->numcpteautr = $numcpteautr;

        return $this;
    }

    public function getCodclasscollp(): ?string
    {
        return $this->codclasscollp;
    }

    public function setCodclasscollp(?string $codclasscollp): static
    {
        $this->codclasscollp = $codclasscollp;

        return $this;
    }

    public function getMontantinscriptp(): ?string
    {
        return $this->montantinscriptp;
    }

    public function setMontantinscriptp(?string $montantinscriptp): static
    {
        $this->montantinscriptp = $montantinscriptp;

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

    public function getNucomptecaisse(): ?string
    {
        return $this->nucomptecaisse;
    }

    public function setNucomptecaisse(?string $nucomptecaisse): static
    {
        $this->nucomptecaisse = $nucomptecaisse;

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

    public function getCodeimpot(): ?string
    {
        return $this->codeimpot;
    }

    public function setCodeimpot(?string $codeimpot): static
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

    public function getDateimpaye(): ?\DateTimeInterface
    {
        return $this->dateimpaye;
    }

    public function setDateimpaye(?\DateTimeInterface $dateimpaye): static
    {
        $this->dateimpaye = $dateimpaye;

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

    public function getCodeniveau(): ?string
    {
        return $this->codeniveau;
    }

    public function setCodeniveau(?string $codeniveau): static
    {
        $this->codeniveau = $codeniveau;

        return $this;
    }

    public function isVirement(): ?bool
    {
        return $this->virement;
    }

    public function setVirement(bool $virement): static
    {
        $this->virement = $virement;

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
