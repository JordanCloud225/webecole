<?php

namespace App\Entity;

use App\Repository\InscriptionformationRepository;
use Doctrine\DBAL\Types\Types;
use Doctrine\ORM\Mapping as ORM;
use Symfony\Component\Serializer\Annotation\Groups;

#[ORM\Entity(repositoryClass: InscriptionformationRepository::class)]
class Inscriptionformation extends EntityBase
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    #[Groups(["show:liste"])]
    private ?int $id = null;

    #[ORM\Column(length: 15)]
    #[Groups(["show:liste"])]
    private ?string $anneescolaire = null;

    #[ORM\Column(length: 12)]
    #[Groups(["show:liste"])]
    private ?string $matetud = null;

    #[ORM\Column(length: 50)]
    #[Groups(["show:liste"])]
    private ?string $nometud = null;

    #[ORM\Column(length: 255)]
    #[Groups(["show:liste"])]
    private ?string $prenometud = null;

    #[ORM\Column(length: 255, nullable: true)]
    #[Groups(["show:liste"])]
    private ?string $lbinscrcptre = null;

    #[ORM\Column(type: Types::DATE_MUTABLE)]
    #[Groups(["show:liste"])]
    private ?\DateTimeInterface $dateinscription = null;

    #[ORM\Column(nullable: true)]
    #[Groups(["show:liste"])]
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
    #[Groups(["show:liste"])]
    private ?bool $priseeencharge = null;

    #[ORM\Column(nullable: true)]
    #[Groups(["show:liste"])]
    private ?bool $enattente = null;

    #[ORM\Column(nullable: true)]
    #[Groups(["show:liste"])]
    private ?bool $redouble = null;

    #[ORM\Column(nullable: true)]
    #[Groups(["show:liste"])]
    private ?bool $neredouble = null;

    #[ORM\Column(nullable: true)]
    #[Groups(["show:liste"])]
    private ?bool $concours = null;

    #[ORM\Column(nullable: true)]
    #[Groups(["show:liste"])]
    private ?bool $inscription = null;

    #[ORM\Column(nullable: true)]
    #[Groups(["show:liste"])]
    private ?bool $reinscription = null;

    #[ORM\Column(nullable: true)]
    #[Groups(["show:liste"])]
    private ?int $mtreduct = null;

    #[ORM\Column(nullable: true)]
    #[Groups(["show:liste"])]
    private ?int $mtremise = null;

    #[ORM\Column(length: 255, nullable: true)]
    #[Groups(["show:liste"])]
    private ?string $mtlettre = null;

    #[ORM\Column(length: 50, nullable: true)]
    #[Groups(["show:liste"])]
    private ?string $type = null;

    #[ORM\Column(nullable: true)]
    #[Groups(["show:liste"])]
    private ?int $totmt = null;

    #[ORM\Column(length: 255, nullable: true)]
    private ?string $autoriserpar = null;

    #[ORM\Column]
    private ?int $siteiua = null;

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getAnneescolaire(): ?string
    {
        return $this->anneescolaire;
    }

    public function setAnneescolaire(string $anneescolaire): static
    {
        $this->anneescolaire = $anneescolaire;

        return $this;
    }

    public function getMatetud(): ?string
    {
        return $this->matetud;
    }

    public function setMatetud(string $matetud): static
    {
        $this->matetud = $matetud;

        return $this;
    }

    public function getNometud(): ?string
    {
        return $this->nometud;
    }

    public function setNometud(string $nometud): static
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

    public function getLbinscrcptre(): ?string
    {
        return $this->lbinscrcptre;
    }

    public function setLbinscrcptre(?string $lbinscrcptre): static
    {
        $this->lbinscrcptre = $lbinscrcptre;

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

    public function isPriseeencharge(): ?bool
    {
        return $this->priseeencharge;
    }

    public function setPriseeencharge(?bool $priseeencharge): static
    {
        $this->priseeencharge = $priseeencharge;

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

    public function getMtreduct(): ?int
    {
        return $this->mtreduct;
    }

    public function setMtreduct(?int $mtreduct): static
    {
        $this->mtreduct = $mtreduct;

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

    public function getType(): ?string
    {
        return $this->type;
    }

    public function setType(?string $type): static
    {
        $this->type = $type;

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

    public function getAutoriserpar(): ?string
    {
        return $this->autoriserpar;
    }

    public function setAutoriserpar(?string $autoriserpar): static
    {
        $this->autoriserpar = $autoriserpar;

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
