<?php

namespace App\Entity;

use App\Repository\EtudiantRepository;
use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\Common\Collections\Collection;
use Doctrine\DBAL\Types\Types;
use Doctrine\ORM\Mapping as ORM;
use Symfony\Component\Serializer\Annotation\Groups;

#[ORM\Entity(repositoryClass: EtudiantRepository::class)]
class Etudiant extends EntityBase
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    #[Groups(["show:liste"])]
    private ?int $id = null;

    #[ORM\Column(length: 12)]
    #[Groups(["show:liste"])]
    private ?string $matetud = null;

    #[ORM\Column(length: 50)]
    #[Groups(["show:liste"])]
    private ?string $nometud = null;

    #[ORM\Column(length: 70)]
    #[Groups(["show:liste"])]
    private ?string $prenometud = null;

    #[ORM\Column(type: Types::DATE_MUTABLE)]
    #[Groups(["show:liste"])]
    private ?\DateTimeInterface $datenaiss = null;

    #[ORM\Column(length: 70, nullable: true)]
    #[Groups(["show:liste"])]
    private ?string $lieunaiss = null;

    #[ORM\Column(length: 2)]
    #[Groups(["show:liste"])]
    private ?string $genreetud = null;

    #[ORM\Column(length: 10, nullable: true)]
    #[Groups(["show:liste"])]
    private ?string $anneeobtention = null;

    #[ORM\Column(length: 30, nullable: true)]
    private ?string $statut = null;

    #[ORM\Column(length: 255, nullable: true)]
    #[Groups(["show:liste"])]
    private ?string $mompere = null;

    #[ORM\Column(length: 255, nullable: true)]
    #[Groups(["show:liste"])]
    private ?string $adressepere = null;

    #[ORM\Column(length: 12, nullable: true)]
    #[Groups(["show:liste"])]
    private ?string $celpere = null;

    #[ORM\Column(length: 255, nullable: true)]
    #[Groups(["show:liste"])]
    private ?string $nommere = null;

    #[ORM\Column(length: 255, nullable: true)]
    private ?string $adressemere = null;

    #[ORM\Column(length: 255, nullable: true)]
    #[Groups(["show:liste"])]
    private ?string $celmere = null;

    #[ORM\Column(length: 100, nullable: true)]
    #[Groups(["show:liste"])]
    private ?string $professionpere = null;

    #[ORM\Column(length: 255, nullable: true)]
    #[Groups(["show:liste"])]
    private ?string $professionmere = null;

    #[ORM\Column(length: 12, nullable: true)]
    private ?string $telbureaumere = null;

    #[ORM\Column(length: 255, nullable: true)]
    #[Groups(["show:liste"])]
    private ?string $lieumere = null;

    #[ORM\Column(length: 100, nullable: true)]
    #[Groups(["show:liste"])]
    private ?string $nomcorrespondant = null;

    #[ORM\Column(length: 12, nullable: true)]
    #[Groups(["show:liste"])]
    private ?string $celcorrespondant = null;

    #[ORM\Column(length: 12, nullable: true)]
    #[Groups(["show:liste"])]
    private ?string $telbureaucorrespondant = null;

    #[ORM\Column(length: 100, nullable: true)]
    #[Groups(["show:liste"])]
    private ?string $professioncorrespondant = null;

    #[ORM\Column(length: 40, nullable: true)]
    #[Groups(["show:liste"])]
    private ?string $matpc = null;

    #[ORM\Column(length: 4, nullable: true)]
    #[Groups(["show:liste"])]
    private ?string $bac = null;

    #[ORM\Column(length: 255, nullable: true)]
    #[Groups(["show:liste"])]
    private ?string $adresseetudiant = null;

    #[ORM\Column(length: 12, nullable: true)]
    #[Groups(["show:liste"])]
    private ?string $contactetudiant = null;

    #[ORM\Column(length: 255, nullable: true)]
    #[Groups(["show:liste"])]
    private ?string $lieutravailpere = null;

    #[ORM\Column(length: 255, nullable: true)]
    #[Groups(["show:liste"])]
    private ?string $lieutravailcorrespondant = null;

    #[ORM\Column(length: 12, nullable: true)]
    private ?string $telburpere = null;

    #[ORM\Column(length: 255, nullable: true)]
    private ?string $mail = null;

    #[ORM\Column(length: 20, nullable: true)]
    #[Groups(["show:liste"])]
    private ?string $matnat = null;

    #[ORM\Column(nullable: true)]
    private ?bool $inscrire = null;

    #[ORM\Column(length: 4, nullable: true)]
    #[Groups(["show:liste"])]
    private ?string $anneeobtbac = null;

    #[ORM\Column(length: 25, nullable: true)]
    #[Groups(["show:liste"])]
    private ?string $mumactenaiss = null;

    #[ORM\Column(length: 255, nullable: true)]
    #[Groups(["show:liste"])]
    private ?string $photoetud = null;

    #[ORM\Column(nullable: true)]
    #[Groups(["show:liste"])]
    private ?int $numtable = null;

    #[ORM\Column(length: 255, nullable: true)]
    #[Groups(["show:liste"])]
    private ?string $mesrs = null;

    #[ORM\Column(length: 30, nullable: true)]
    private ?string $nommotif = null;

    #[ORM\Column(length: 40, nullable: true)]
    private ?string $prenommotif = null;

    #[ORM\Column(length: 100, nullable: true)]
    private ?string $lieunaissmotif = null;

    #[ORM\Column(length: 255, nullable: true)]
    #[Groups(["show:liste"])]
    private ?string $emailiua = null;

    #[ORM\Column(nullable: true)]
    private ?bool $carnonpaye = null;

    #[ORM\ManyToOne(inversedBy: 'etudiants')]
    private ?Etablissement $codeetabs = null;

    /**
     * @var Collection<int, Contrat>
     */
    #[ORM\OneToMany(targetEntity: Contrat::class, mappedBy: 'etudiants')]
    private Collection $contrats;

    /**
     * @var Collection<int, Inscription>
     */
    #[ORM\OneToMany(targetEntity: Inscription::class, mappedBy: 'etudiants')]
    private Collection $inscriptions;

    /**
     * @var Collection<int, Modalitepaiement>
     */
    #[ORM\OneToMany(targetEntity: Modalitepaiement::class, mappedBy: 'etudiants')]
    private Collection $modalitepaiements;

    #[ORM\Column(length: 100, nullable: true)]
    #[Groups(["show:liste"])]
    private ?string $nationalite = null;

    #[ORM\Column(length: 255, nullable: true)]
    #[Groups(["show:liste"])]
    private ?string $mailetud = null;

    #[ORM\Column(length: 25, nullable: true)]
    #[Groups(["show:liste"])]
    private ?string $contactwhatetud = null;

    #[ORM\Column(length: 50, nullable: true)]
    #[Groups(["show:liste"])]
    private ?string $villebac = null;

    #[ORM\Column(length: 255, nullable: true)]
    #[Groups(["show:liste"])]
    private ?string $ecoleprove = null;

    #[ORM\Column]
    private ?int $siteiua = null;



    public function __construct()
    {
        $this->contrats = new ArrayCollection();
        $this->inscriptions = new ArrayCollection();
        $this->modalitepaiements = new ArrayCollection();
    }

    public function getId(): ?int
    {
        return $this->id;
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

    public function getDatenaiss(): ?\DateTimeInterface
    {
        return $this->datenaiss;
    }

    public function setDatenaiss(\DateTimeInterface $datenaiss): static
    {
        $this->datenaiss = $datenaiss;

        return $this;
    }

    public function getLieunaiss(): ?string
    {
        return $this->lieunaiss;
    }

    public function setLieunaiss(?string $lieunaiss): static
    {
        $this->lieunaiss = $lieunaiss;

        return $this;
    }

    public function getGenreetud(): ?string
    {
        return $this->genreetud;
    }

    public function setGenreetud(string $genreetud): static
    {
        $this->genreetud = $genreetud;

        return $this;
    }

    public function getAnneeobtention(): ?string
    {
        return $this->anneeobtention;
    }

    public function setAnneeobtention(?string $anneeobtention): static
    {
        $this->anneeobtention = $anneeobtention;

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

    public function getMompere(): ?string
    {
        return $this->mompere;
    }

    public function setMompere(?string $mompere): static
    {
        $this->mompere = $mompere;

        return $this;
    }

    public function getAdressepere(): ?string
    {
        return $this->adressepere;
    }

    public function setAdressepere(?string $adressepere): static
    {
        $this->adressepere = $adressepere;

        return $this;
    }

    public function getCelpere(): ?string
    {
        return $this->celpere;
    }

    public function setCelpere(?string $celpere): static
    {
        $this->celpere = $celpere;

        return $this;
    }

    public function getNommere(): ?string
    {
        return $this->nommere;
    }

    public function setNommere(?string $nommere): static
    {
        $this->nommere = $nommere;

        return $this;
    }

    public function getAdressemere(): ?string
    {
        return $this->adressemere;
    }

    public function setAdressemere(?string $adressemere): static
    {
        $this->adressemere = $adressemere;

        return $this;
    }

    public function getCelmere(): ?string
    {
        return $this->celmere;
    }

    public function setCelmere(?string $celmere): static
    {
        $this->celmere = $celmere;

        return $this;
    }

    public function getProfessionpere(): ?string
    {
        return $this->professionpere;
    }

    public function setProfessionpere(?string $professionpere): static
    {
        $this->professionpere = $professionpere;

        return $this;
    }

    public function getProfessionmere(): ?string
    {
        return $this->professionmere;
    }

    public function setProfessionmere(?string $professionmere): static
    {
        $this->professionmere = $professionmere;

        return $this;
    }

    public function getTelbureaumere(): ?string
    {
        return $this->telbureaumere;
    }

    public function setTelbureaumere(?string $telbureaumere): static
    {
        $this->telbureaumere = $telbureaumere;

        return $this;
    }

    public function getLieumere(): ?string
    {
        return $this->lieumere;
    }

    public function setLieumere(?string $lieumere): static
    {
        $this->lieumere = $lieumere;

        return $this;
    }

    public function getNomcorrespondant(): ?string
    {
        return $this->nomcorrespondant;
    }

    public function setNomcorrespondant(?string $nomcorrespondant): static
    {
        $this->nomcorrespondant = $nomcorrespondant;

        return $this;
    }

    public function getCelcorrespondant(): ?string
    {
        return $this->celcorrespondant;
    }

    public function setCelcorrespondant(?string $celcorrespondant): static
    {
        $this->celcorrespondant = $celcorrespondant;

        return $this;
    }

    public function getTelbureaucorrespondant(): ?string
    {
        return $this->telbureaucorrespondant;
    }

    public function setTelbureaucorrespondant(?string $telbureaucorrespondant): static
    {
        $this->telbureaucorrespondant = $telbureaucorrespondant;

        return $this;
    }

    public function getProfessioncorrespondant(): ?string
    {
        return $this->professioncorrespondant;
    }

    public function setProfessioncorrespondant(?string $professioncorrespondant): static
    {
        $this->professioncorrespondant = $professioncorrespondant;

        return $this;
    }

    public function getMatpc(): ?string
    {
        return $this->matpc;
    }

    public function setMatpc(?string $matpc): static
    {
        $this->matpc = $matpc;

        return $this;
    }

    public function getBac(): ?string
    {
        return $this->bac;
    }

    public function setBac(?string $bac): static
    {
        $this->bac = $bac;

        return $this;
    }

    public function getAdresseetudiant(): ?string
    {
        return $this->adresseetudiant;
    }

    public function setAdresseetudiant(?string $adresseetudiant): static
    {
        $this->adresseetudiant = $adresseetudiant;

        return $this;
    }

    public function getContactetudiant(): ?string
    {
        return $this->contactetudiant;
    }
    public function to_string():string
    {
        return $this->contactetudiant;
    }

    public function setContactetudiant(?string $contactetudiant): static
    {
        $this->contactetudiant = $contactetudiant;

        return $this;
    }

    public function getLieutravailpere(): ?string
    {
        return $this->lieutravailpere;
    }

    public function setLieutravailpere(?string $lieutravailpere): static
    {
        $this->lieutravailpere = $lieutravailpere;

        return $this;
    }

    public function getLieutravailcorrespondant(): ?string
    {
        return $this->lieutravailcorrespondant;
    }

    public function setLieutravailcorrespondant(?string $lieutravailcorrespondant): static
    {
        $this->lieutravailcorrespondant = $lieutravailcorrespondant;

        return $this;
    }

    public function getTelburpere(): ?string
    {
        return $this->telburpere;
    }

    public function setTelburpere(?string $telburpere): static
    {
        $this->telburpere = $telburpere;

        return $this;
    }

    public function getMail(): ?string
    {
        return $this->mail;
    }

    public function setMail(?string $mail): static
    {
        $this->mail = $mail;

        return $this;
    }

    public function getMatnat(): ?string
    {
        return $this->matnat;
    }

    public function setMatnat(?string $matnat): static
    {
        $this->matnat = $matnat;

        return $this;
    }

    public function isInscrire(): ?bool
    {
        return $this->inscrire;
    }

    public function setInscrire(?bool $inscrire): static
    {
        $this->inscrire = $inscrire;

        return $this;
    }

    public function getAnneeobtbac(): ?string
    {
        return $this->anneeobtbac;
    }

    public function setAnneeobtbac(?string $anneeobtbac): static
    {
        $this->anneeobtbac = $anneeobtbac;

        return $this;
    }

    public function getMumactenaiss(): ?string
    {
        return $this->mumactenaiss;
    }

    public function setMumactenaiss(?string $mumactenaiss): static
    {
        $this->mumactenaiss = $mumactenaiss;

        return $this;
    }

    public function getPhotoetud(): ?string
    {
        return $this->photoetud;
    }

    public function setPhotoetud(?string $photoetud): static
    {
        $this->photoetud = $photoetud;

        return $this;
    }

    public function getNumtable(): ?int
    {
        return $this->numtable;
    }

    public function setNumtable(?int $numtable): static
    {
        $this->numtable = $numtable;

        return $this;
    }

    public function getMesrs(): ?string
    {
        return $this->mesrs;
    }

    public function setMesrs(?string $mesrs): static
    {
        $this->mesrs = $mesrs;

        return $this;
    }

    public function getNommotif(): ?string
    {
        return $this->nommotif;
    }

    public function setNommotif(?string $nommotif): static
    {
        $this->nommotif = $nommotif;

        return $this;
    }

    public function getPrenommotif(): ?string
    {
        return $this->prenommotif;
    }

    public function setPrenommotif(?string $prenommotif): static
    {
        $this->prenommotif = $prenommotif;

        return $this;
    }

    public function getLieunaissmotif(): ?string
    {
        return $this->lieunaissmotif;
    }

    public function setLieunaissmotif(?string $lieunaissmotif): static
    {
        $this->lieunaissmotif = $lieunaissmotif;

        return $this;
    }

    public function getEmailiua(): ?string
    {
        return $this->emailiua;
    }

    public function setEmailiua(?string $emailiua): static
    {
        $this->emailiua = $emailiua;

        return $this;
    }

    public function isCarnonpaye(): ?bool
    {
        return $this->carnonpaye;
    }

    public function setCarnonpaye(?bool $carnonpaye): static
    {
        $this->carnonpaye = $carnonpaye;

        return $this;
    }

    public function getCodeetabs(): ?Etablissement
    {
        return $this->codeetabs;
    }

    public function setCodeetabs(?Etablissement $codeetabs): static
    {
        $this->codeetabs = $codeetabs;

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
            $contrat->setEtudiants($this);
        }

        return $this;
    }

    public function removeContrat(Contrat $contrat): static
    {
        if ($this->contrats->removeElement($contrat)) {
            // set the owning side to null (unless already changed)
            if ($contrat->getEtudiants() === $this) {
                $contrat->setEtudiants(null);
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
            $inscription->setEtudiants($this);
        }

        return $this;
    }

    public function removeInscription(Inscription $inscription): static
    {
        if ($this->inscriptions->removeElement($inscription)) {
            // set the owning side to null (unless already changed)
            if ($inscription->getEtudiants() === $this) {
                $inscription->setEtudiants(null);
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
            $modalitepaiement->setEtudiants($this);
        }

        return $this;
    }

    public function removeModalitepaiement(Modalitepaiement $modalitepaiement): static
    {
        if ($this->modalitepaiements->removeElement($modalitepaiement)) {
            // set the owning side to null (unless already changed)
            if ($modalitepaiement->getEtudiants() === $this) {
                $modalitepaiement->setEtudiants(null);
            }
        }

        return $this;
    }

    public function getNationalite(): ?string
    {
        return $this->nationalite;
    }

    public function setNationalite(?string $nationalite): static
    {
        $this->nationalite = $nationalite;

        return $this;
    }

    public function getMailetud(): ?string
    {
        return $this->mailetud;
    }

    public function setMailetud(?string $mailetud): static
    {
        $this->mailetud = $mailetud;

        return $this;
    }

    public function getContactwhatetud(): ?string
    {
        return $this->contactwhatetud;
    }

    public function setContactwhatetud(?string $contactwhatetud): static
    {
        $this->contactwhatetud = $contactwhatetud;

        return $this;
    }

    public function getVillebac(): ?string
    {
        return $this->villebac;
    }

    public function setVillebac(?string $villebac): static
    {
        $this->villebac = $villebac;

        return $this;
    }

    public function getEcoleprove(): ?string
    {
        return $this->ecoleprove;
    }

    public function setEcoleprove(?string $ecoleprove): static
    {
        $this->ecoleprove = $ecoleprove;

        return $this;
    }
    public function __toString(): string
    {
        return $this->matetud." ". $this->nometud ." ". $this->prenometud;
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
