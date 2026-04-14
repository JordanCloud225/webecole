<?php

namespace App\Entity;

use App\Repository\PaiementRepository;
use Doctrine\DBAL\Types\Types;
use Doctrine\ORM\Mapping as ORM;
use Symfony\Component\Serializer\Annotation\Groups;

#[ORM\Entity(repositoryClass: PaiementRepository::class)]
class Paiement extends EntityBase
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    #[Groups(["show:liste"])]
    private ?int $id = null;

    #[ORM\Column(length: 15)]
    #[Groups(["show:liste"])]
    private ?string $codeanneescolaire = null;

    #[ORM\Column(length: 12)]
    #[Groups(["show:liste"])]
    private ?string $matetud = null;

    #[ORM\Column(nullable: true)]
    private ?int $ordmois = null;

    #[ORM\Column(length: 10, nullable: true)]
    private ?string $codtranchmois = null;

    #[ORM\Column(nullable: true)]
    #[Groups(["show:liste"])]
    private ?int $montantverse = null;

    #[ORM\Column(nullable: true)]
    #[Groups(["show:liste"])]
    private ?int $coderecu = null;

    #[ORM\Column(type: Types::DATE_MUTABLE)]
    #[Groups(["show:liste"])]
    private ?\DateTimeInterface $datepaiement = null;

    #[ORM\Column(length: 255, nullable: true)]
    #[Groups(["show:liste"])]
    private ?string $codclass = null;

    #[ORM\Column(length: 8, nullable: true)]
    #[Groups(["show:liste"])]
    private ?string $numrecu = null;

    #[ORM\Column(length: 255, nullable: true)]
    #[Groups(["show:liste"])]
    private ?string $identetud = null;

    #[ORM\Column(length: 30, nullable: true)]
    #[Groups(["show:liste"])]
    private ?string $enreglemt = null;

    #[ORM\Column(length: 15, nullable: true)]
    #[Groups(["show:liste"])]
    private ?string $numcheque = null;

    #[ORM\Column(length: 15, nullable: true)]
    #[Groups(["show:liste"])]
    private ?string $banque = null;

    #[ORM\Column(length: 15, nullable: true)]
    private ?string $operateur = null;

    #[ORM\Column(nullable: true)]
    private ?bool $entreesuppr = null;

    #[ORM\Column(nullable: true)]
    private ?bool $reajust = null;

    #[ORM\Column(nullable: true)]
    #[Groups(["show:liste"])]
    private ?int $fraisinscriptionp = null;

    #[ORM\Column(nullable: true)]
    #[Groups(["show:liste"])]
    private ?int $fraisannexep = null;

    #[ORM\Column(nullable: true)]
    private ?int $fraisscolarite = null;

    #[ORM\Column(length: 15, nullable: true)]
    private ?string $operateursuppr = null;

    #[ORM\Column(type: Types::TIME_MUTABLE, nullable: true)]
    private ?\DateTimeInterface $heures = null;

    #[ORM\Column(type: Types::DATE_MUTABLE, nullable: true)]
    private ?\DateTimeInterface $datemotif = null;

    #[ORM\Column(length: 60, nullable: true)]
    private ?string $objetsuppr = null;

    #[ORM\Column(nullable: true)]
    private ?bool $verification = null;

    #[ORM\Column(nullable: true)]
    private ?int $mtchequech = null;

    #[ORM\Column(nullable: true)]
    private ?int $mtespecech = null;

    #[ORM\Column(nullable: true)]
    private ?int $mtvirementch = null;

    #[ORM\Column(nullable: true)]
    private ?int $mtautresch = null;

    #[ORM\Column(nullable: true)]
    #[Groups(["show:liste"])]
    private ?int $numcptecaisse = null;

    #[ORM\Column(nullable: true)]
    #[Groups(["show:liste"])]
    private ?int $numcptecheque = null;

    #[ORM\Column(nullable: true)]
    #[Groups(["show:liste"])]
    private ?int $numcptevirement = null;

    #[ORM\Column(nullable: true)]
    private ?int $numcpteautre = null;

    #[ORM\Column(nullable: true)]
    private ?int $codeclasscolp = null;

    #[ORM\Column(nullable: true)]
    private ?int $montantinscription = null;

    #[ORM\Column(length: 17, nullable: true)]
    private ?string $comptecltp = null;

    #[ORM\Column(nullable: true)]
    #[Groups(["show:liste"])]
    private ?int $montantcaisse = null;

    #[ORM\Column(nullable: true)]
    private ?int $codeimpot = null;

    #[ORM\Column(nullable: true)]
    private ?int $mtimpaye = null;

    #[ORM\Column(nullable: true)]
    private ?int $opimpaye = null;

    #[ORM\Column(length: 255, nullable: true)]
    private ?string $mtlettre = null;

    #[ORM\Column(nullable: true)]
    private ?int $mtimpot = null;

    #[ORM\Column(nullable: true)]
    private ?int $mtimpayech = null;

    #[ORM\Column(type: Types::DATE_MUTABLE, nullable: true)]
    private ?\DateTimeInterface $dateimpaye = null;

    #[ORM\Column(length: 12, nullable: true)]
    private ?string $codeniveau = null;

    #[ORM\Column(nullable: true)]
    private ?int $codedepartment = null;

    #[ORM\Column(length: 10, nullable: true)]
    private ?string $reports = null;

    #[ORM\Column(length: 255, nullable: true)]
    private ?string $operateurmodif = null;

    #[ORM\Column(nullable: true)]
    private ?int $montantmodif = null;

    #[ORM\Column(type: Types::DATE_MUTABLE, nullable: true)]
    private ?\DateTimeInterface $datemodif = null;

    #[ORM\Column(type: Types::TIME_MUTABLE, nullable: true)]
    private ?\DateTimeInterface $heuremodif = null;

    #[ORM\Column(nullable: true)]
    private ?bool $reportint = null;

    #[ORM\Column(nullable: true)]
    private ?bool $nonmodifmt = null;
    #[ORM\Column(nullable: true)]
    private ?int $numcptepchmes = null;

    #[ORM\Column(nullable: true)]
    private ?int $numcptepchmd = null;

    #[ORM\Column(nullable: true)]
    private ?int $numcptepchcp = null;

    #[ORM\Column(nullable: true)]
    private ?int $numcptepchorgint = null;

    #[ORM\Column(length: 20)]
    private ?string $modepaiement = null;

    #[ORM\Column]
    private ?int $siteiua = null;

    #[ORM\Column(nullable: true)]
    private ?bool $autres = null;

    #[ORM\Column(nullable: true)]
    private ?bool $espece = null;

    #[ORM\Column(nullable: true)]
    private ?bool $cheque = null;

    #[ORM\Column(nullable: true)]
    private ?bool $virement = null;

    #[ORM\Column(nullable: true)]
    private ?bool $pchcp = null;

    #[ORM\Column(nullable: true)]
    private ?bool $pchorgint = null;

    #[ORM\Column(nullable: true)]
    private ?bool $pchmd = null;

    #[ORM\Column(nullable: true)]
    private ?bool $pchmes = null;

    /**
     * @return int|null
     */
    public function getId(): ?int
    {
        return $this->id;
    }

    /**
     * @param int|null $id
     */
    public function setId(?int $id): void
    {
        $this->id = $id;
    }

    /**
     * @return string|null
     */
    public function getCodeanneescolaire(): ?string
    {
        return $this->codeanneescolaire;
    }

    /**
     * @param string|null $codeanneescolaire
     */
    public function setCodeanneescolaire(?string $codeanneescolaire): void
    {
        $this->codeanneescolaire = $codeanneescolaire;
    }

    /**
     * @return string|null
     */
    public function getMatetud(): ?string
    {
        return $this->matetud;
    }

    /**
     * @param string|null $matetud
     */
    public function setMatetud(?string $matetud): void
    {
        $this->matetud = $matetud;
    }

    /**
     * @return int|null
     */
    public function getOrdmois(): ?int
    {
        return $this->ordmois;
    }

    /**
     * @param int|null $ordmois
     */
    public function setOrdmois(?int $ordmois): void
    {
        $this->ordmois = $ordmois;
    }

    /**
     * @return string|null
     */
    public function getCodtranchmois(): ?string
    {
        return $this->codtranchmois;
    }

    /**
     * @param string|null $codtranchmois
     */
    public function setCodtranchmois(?string $codtranchmois): void
    {
        $this->codtranchmois = $codtranchmois;
    }

    /**
     * @return int|null
     */
    public function getMontantverse(): ?int
    {
        return $this->montantverse;
    }

    /**
     * @param int|null $montantverse
     */
    public function setMontantverse(?int $montantverse): void
    {
        $this->montantverse = $montantverse;
    }

    /**
     * @return int|null
     */
    public function getCoderecu(): ?int
    {
        return $this->coderecu;
    }

    /**
     * @param int|null $coderecu
     */
    public function setCoderecu(?int $coderecu): void
    {
        $this->coderecu = $coderecu;
    }

    /**
     * @return \DateTimeInterface|null
     */
    public function getDatepaiement(): ?\DateTimeInterface
    {
        return $this->datepaiement;
    }

    /**
     * @param \DateTimeInterface|null $datepaiement
     */
    public function setDatepaiement(?\DateTimeInterface $datepaiement): void
    {
        $this->datepaiement = $datepaiement;
    }

    /**
     * @return string|null
     */
    public function getCodclass(): ?string
    {
        return $this->codclass;
    }

    /**
     * @param string|null $codclass
     */
    public function setCodclass(?string $codclass): void
    {
        $this->codclass = $codclass;
    }

    /**
     * @return string|null
     */
    public function getNumrecu(): ?string
    {
        return $this->numrecu;
    }

    /**
     * @param string|null $numrecu
     */
    public function setNumrecu(?string $numrecu): void
    {
        $this->numrecu = $numrecu;
    }

    /**
     * @return string|null
     */
    public function getIdentetud(): ?string
    {
        return $this->identetud;
    }

    /**
     * @param string|null $identetud
     */
    public function setIdentetud(?string $identetud): void
    {
        $this->identetud = $identetud;
    }

    /**
     * @return string|null
     */
    public function getEnreglemt(): ?string
    {
        return $this->enreglemt;
    }

    /**
     * @param string|null $enreglemt
     */
    public function setEnreglemt(?string $enreglemt): void
    {
        $this->enreglemt = $enreglemt;
    }

    /**
     * @return string|null
     */
    public function getNumcheque(): ?string
    {
        return $this->numcheque;
    }

    /**
     * @param string|null $numcheque
     */
    public function setNumcheque(?string $numcheque): void
    {
        $this->numcheque = $numcheque;
    }

    /**
     * @return string|null
     */
    public function getBanque(): ?string
    {
        return $this->banque;
    }

    /**
     * @param string|null $banque
     */
    public function setBanque(?string $banque): void
    {
        $this->banque = $banque;
    }

    /**
     * @return string|null
     */
    public function getOperateur(): ?string
    {
        return $this->operateur;
    }

    /**
     * @param string|null $operateur
     */
    public function setOperateur(?string $operateur): void
    {
        $this->operateur = $operateur;
    }

    /**
     * @return bool|null
     */
    public function getEntreesuppr(): ?bool
    {
        return $this->entreesuppr;
    }

    /**
     * @param bool|null $entreesuppr
     */
    public function setEntreesuppr(?bool $entreesuppr): void
    {
        $this->entreesuppr = $entreesuppr;
    }

    /**
     * @return bool|null
     */
    public function getReajust(): ?bool
    {
        return $this->reajust;
    }

    /**
     * @param bool|null $reajust
     */
    public function setReajust(?bool $reajust): void
    {
        $this->reajust = $reajust;
    }

    /**
     * @return int|null
     */
    public function getFraisinscriptionp(): ?int
    {
        return $this->fraisinscriptionp;
    }

    /**
     * @param int|null $fraisinscriptionp
     */
    public function setFraisinscriptionp(?int $fraisinscriptionp): void
    {
        $this->fraisinscriptionp = $fraisinscriptionp;
    }

    /**
     * @return int|null
     */
    public function getFraisannexep(): ?int
    {
        return $this->fraisannexep;
    }

    /**
     * @param int|null $fraisannexep
     */
    public function setFraisannexep(?int $fraisannexep): void
    {
        $this->fraisannexep = $fraisannexep;
    }

    /**
     * @return int|null
     */
    public function getFraisscolarite(): ?int
    {
        return $this->fraisscolarite;
    }

    /**
     * @param int|null $fraisscolarite
     */
    public function setFraisscolarite(?int $fraisscolarite): void
    {
        $this->fraisscolarite = $fraisscolarite;
    }

    /**
     * @return string|null
     */
    public function getOperateursuppr(): ?string
    {
        return $this->operateursuppr;
    }

    /**
     * @param string|null $operateursuppr
     */
    public function setOperateursuppr(?string $operateursuppr): void
    {
        $this->operateursuppr = $operateursuppr;
    }

    /**
     * @return \DateTimeInterface|null
     */
    public function getHeures(): ?\DateTimeInterface
    {
        return $this->heures;
    }

    /**
     * @param \DateTimeInterface|null $heures
     */
    public function setHeures(?\DateTimeInterface $heures): void
    {
        $this->heures = $heures;
    }

    /**
     * @return \DateTimeInterface|null
     */
    public function getDatemotif(): ?\DateTimeInterface
    {
        return $this->datemotif;
    }

    /**
     * @param \DateTimeInterface|null $datemotif
     */
    public function setDatemotif(?\DateTimeInterface $datemotif): void
    {
        $this->datemotif = $datemotif;
    }

    /**
     * @return string|null
     */
    public function getObjetsuppr(): ?string
    {
        return $this->objetsuppr;
    }

    /**
     * @param string|null $objetsuppr
     */
    public function setObjetsuppr(?string $objetsuppr): void
    {
        $this->objetsuppr = $objetsuppr;
    }

    /**
     * @return bool|null
     */
    public function getVerification(): ?bool
    {
        return $this->verification;
    }

    /**
     * @param bool|null $verification
     */
    public function setVerification(?bool $verification): void
    {
        $this->verification = $verification;
    }

    /**
     * @return int|null
     */
    public function getMtchequech(): ?int
    {
        return $this->mtchequech;
    }

    /**
     * @param int|null $mtchequech
     */
    public function setMtchequech(?int $mtchequech): void
    {
        $this->mtchequech = $mtchequech;
    }

    /**
     * @return int|null
     */
    public function getMtespecech(): ?int
    {
        return $this->mtespecech;
    }

    /**
     * @param int|null $mtespecech
     */
    public function setMtespecech(?int $mtespecech): void
    {
        $this->mtespecech = $mtespecech;
    }

    /**
     * @return int|null
     */
    public function getMtvirementch(): ?int
    {
        return $this->mtvirementch;
    }

    /**
     * @param int|null $mtvirementch
     */
    public function setMtvirementch(?int $mtvirementch): void
    {
        $this->mtvirementch = $mtvirementch;
    }

    /**
     * @return int|null
     */
    public function getMtautresch(): ?int
    {
        return $this->mtautresch;
    }

    /**
     * @param int|null $mtautresch
     */
    public function setMtautresch(?int $mtautresch): void
    {
        $this->mtautresch = $mtautresch;
    }

    /**
     * @return int|null
     */
    public function getNumcptecaisse(): ?int
    {
        return $this->numcptecaisse;
    }

    /**
     * @param int|null $numcptecaisse
     */
    public function setNumcptecaisse(?int $numcptecaisse): void
    {
        $this->numcptecaisse = $numcptecaisse;
    }

    /**
     * @return int|null
     */
    public function getNumcptecheque(): ?int
    {
        return $this->numcptecheque;
    }

    /**
     * @param int|null $numcptecheque
     */
    public function setNumcptecheque(?int $numcptecheque): void
    {
        $this->numcptecheque = $numcptecheque;
    }

    /**
     * @return int|null
     */
    public function getNumcptevirement(): ?int
    {
        return $this->numcptevirement;
    }

    /**
     * @param int|null $numcptevirement
     */
    public function setNumcptevirement(?int $numcptevirement): void
    {
        $this->numcptevirement = $numcptevirement;
    }

    /**
     * @return int|null
     */
    public function getNumcpteautre(): ?int
    {
        return $this->numcpteautre;
    }

    /**
     * @param int|null $numcpteautre
     */
    public function setNumcpteautre(?int $numcpteautre): void
    {
        $this->numcpteautre = $numcpteautre;
    }

    /**
     * @return int|null
     */
    public function getCodeclasscolp(): ?int
    {
        return $this->codeclasscolp;
    }

    /**
     * @param int|null $codeclasscolp
     */
    public function setCodeclasscolp(?int $codeclasscolp): void
    {
        $this->codeclasscolp = $codeclasscolp;
    }

    /**
     * @return int|null
     */
    public function getMontantinscription(): ?int
    {
        return $this->montantinscription;
    }

    /**
     * @param int|null $montantinscription
     */
    public function setMontantinscription(?int $montantinscription): void
    {
        $this->montantinscription = $montantinscription;
    }

    /**
     * @return string|null
     */
    public function getComptecltp(): ?string
    {
        return $this->comptecltp;
    }

    /**
     * @param string|null $comptecltp
     */
    public function setComptecltp(?string $comptecltp): void
    {
        $this->comptecltp = $comptecltp;
    }

    /**
     * @return int|null
     */
    public function getMontantcaisse(): ?int
    {
        return $this->montantcaisse;
    }

    /**
     * @param int|null $montantcaisse
     */
    public function setMontantcaisse(?int $montantcaisse): void
    {
        $this->montantcaisse = $montantcaisse;
    }

    /**
     * @return int|null
     */
    public function getCodeimpot(): ?int
    {
        return $this->codeimpot;
    }

    /**
     * @param int|null $codeimpot
     */
    public function setCodeimpot(?int $codeimpot): void
    {
        $this->codeimpot = $codeimpot;
    }

    /**
     * @return int|null
     */
    public function getMtimpaye(): ?int
    {
        return $this->mtimpaye;
    }

    /**
     * @param int|null $mtimpaye
     */
    public function setMtimpaye(?int $mtimpaye): void
    {
        $this->mtimpaye = $mtimpaye;
    }

    /**
     * @return int|null
     */
    public function getOpimpaye(): ?int
    {
        return $this->opimpaye;
    }

    /**
     * @param int|null $opimpaye
     */
    public function setOpimpaye(?int $opimpaye): void
    {
        $this->opimpaye = $opimpaye;
    }

    /**
     * @return string|null
     */
    public function getMtlettre(): ?string
    {
        return $this->mtlettre;
    }

    /**
     * @param string|null $mtlettre
     */
    public function setMtlettre(?string $mtlettre): void
    {
        $this->mtlettre = $mtlettre;
    }

    /**
     * @return int|null
     */
    public function getMtimpot(): ?int
    {
        return $this->mtimpot;
    }

    /**
     * @param int|null $mtimpot
     */
    public function setMtimpot(?int $mtimpot): void
    {
        $this->mtimpot = $mtimpot;
    }

    /**
     * @return int|null
     */
    public function getMtimpayech(): ?int
    {
        return $this->mtimpayech;
    }

    /**
     * @param int|null $mtimpayech
     */
    public function setMtimpayech(?int $mtimpayech): void
    {
        $this->mtimpayech = $mtimpayech;
    }

    /**
     * @return \DateTimeInterface|null
     */
    public function getDateimpaye(): ?\DateTimeInterface
    {
        return $this->dateimpaye;
    }

    /**
     * @param \DateTimeInterface|null $dateimpaye
     */
    public function setDateimpaye(?\DateTimeInterface $dateimpaye): void
    {
        $this->dateimpaye = $dateimpaye;
    }

    /**
     * @return string|null
     */
    public function getCodeniveau(): ?string
    {
        return $this->codeniveau;
    }

    /**
     * @param string|null $codeniveau
     */
    public function setCodeniveau(?string $codeniveau): void
    {
        $this->codeniveau = $codeniveau;
    }

    /**
     * @return int|null
     */
    public function getCodedepartment(): ?int
    {
        return $this->codedepartment;
    }

    /**
     * @param int|null $codedepartment
     */
    public function setCodedepartment(?int $codedepartment): void
    {
        $this->codedepartment = $codedepartment;
    }

    /**
     * @return string|null
     */
    public function getReports(): ?string
    {
        return $this->reports;
    }

    /**
     * @param string|null $reports
     */
    public function setReports(?string $reports): void
    {
        $this->reports = $reports;
    }

    /**
     * @return string|null
     */
    public function getOperateurmodif(): ?string
    {
        return $this->operateurmodif;
    }

    /**
     * @param string|null $operateurmodif
     */
    public function setOperateurmodif(?string $operateurmodif): void
    {
        $this->operateurmodif = $operateurmodif;
    }

    /**
     * @return int|null
     */
    public function getMontantmodif(): ?int
    {
        return $this->montantmodif;
    }

    /**
     * @param int|null $montantmodif
     */
    public function setMontantmodif(?int $montantmodif): void
    {
        $this->montantmodif = $montantmodif;
    }

    /**
     * @return \DateTimeInterface|null
     */
    public function getDatemodif(): ?\DateTimeInterface
    {
        return $this->datemodif;
    }

    /**
     * @param \DateTimeInterface|null $datemodif
     */
    public function setDatemodif(?\DateTimeInterface $datemodif): void
    {
        $this->datemodif = $datemodif;
    }

    /**
     * @return \DateTimeInterface|null
     */
    public function getHeuremodif(): ?\DateTimeInterface
    {
        return $this->heuremodif;
    }

    /**
     * @param \DateTimeInterface|null $heuremodif
     */
    public function setHeuremodif(?\DateTimeInterface $heuremodif): void
    {
        $this->heuremodif = $heuremodif;
    }

    /**
     * @return bool|null
     */
    public function getReportint(): ?bool
    {
        return $this->reportint;
    }

    /**
     * @param bool|null $reportint
     */
    public function setReportint(?bool $reportint): void
    {
        $this->reportint = $reportint;
    }

    /**
     * @return bool|null
     */
    public function getNonmodifmt(): ?bool
    {
        return $this->nonmodifmt;
    }

    /**
     * @param bool|null $nonmodifmt
     */
    public function setNonmodifmt(?bool $nonmodifmt): void
    {
        $this->nonmodifmt = $nonmodifmt;
    }

    /**
     * @return int|null
     */
    public function getNumcptepchmes(): ?int
    {
        return $this->numcptepchmes;
    }

    /**
     * @param int|null $numcptepchmes
     */
    public function setNumcptepchmes(?int $numcptepchmes): void
    {
        $this->numcptepchmes = $numcptepchmes;
    }

    /**
     * @return int|null
     */
    public function getNumcptepchmd(): ?int
    {
        return $this->numcptepchmd;
    }

    /**
     * @param int|null $numcptepchmd
     */
    public function setNumcptepchmd(?int $numcptepchmd): void
    {
        $this->numcptepchmd = $numcptepchmd;
    }

    /**
     * @return int|null
     */
    public function getNumcptepchcp(): ?int
    {
        return $this->numcptepchcp;
    }

    /**
     * @param int|null $numcptepchcp
     */
    public function setNumcptepchcp(?int $numcptepchcp): void
    {
        $this->numcptepchcp = $numcptepchcp;
    }

    /**
     * @return int|null
     */
    public function getNumcptepchorgint(): ?int
    {
        return $this->numcptepchorgint;
    }

    /**
     * @param int|null $numcptepchorgint
     */
    public function setNumcptepchorgint(?int $numcptepchorgint): void
    {
        $this->numcptepchorgint = $numcptepchorgint;
    }

    public function getModepaiement(): ?string
    {
        return $this->modepaiement;
    }

    public function setModepaiement(string $modepaiement): static
    {
        $this->modepaiement = $modepaiement;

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

    public function isAutres(): ?bool
    {
        return $this->autres;
    }

    public function setAutres(bool $autres): static
    {
        $this->autres = $autres;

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

    public function isCheque(): ?bool
    {
        return $this->cheque;
    }

    public function setCheque(bool $cheque): static
    {
        $this->cheque = $cheque;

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

    public function isPchcp(): ?bool
    {
        return $this->pchcp;
    }

    public function setPchcp(bool $pchcp): static
    {
        $this->pchcp = $pchcp;

        return $this;
    }

    public function isPchorgint(): ?bool
    {
        return $this->pchorgint;
    }

    public function setPchorgint(bool $pchorgint): static
    {
        $this->pchorgint = $pchorgint;

        return $this;
    }

    public function isPchmd(): ?bool
    {
        return $this->pchmd;
    }

    public function setPchmd(bool $pchmd): static
    {
        $this->pchmd = $pchmd;

        return $this;
    }

    public function isPchmes(): ?bool
    {
        return $this->pchmes;
    }

    public function setPchmes(bool $pchmes): static
    {
        $this->pchmes = $pchmes;

        return $this;
    }
}
