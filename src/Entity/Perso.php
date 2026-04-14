<?php

namespace App\Entity;

use App\Repository\PersoRepository;
use Doctrine\DBAL\Types\Types;
use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity(repositoryClass: PersoRepository::class)]
class Perso extends EntityBase
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\Column(length: 255, nullable: true)]
    private ?string $codetab = null;

    #[ORM\Column(length: 255, nullable: true)]
    private ?string $matetud = null;

    #[ORM\Column(type: Types::DATE_MUTABLE, nullable: true)]
    private ?\DateTimeInterface $datnaissetud = null;

    #[ORM\Column(length: 255, nullable: true)]
    private ?string $lnaissetud = null;

    #[ORM\Column(length: 255, nullable: true)]
    private ?string $nometud = null;

    #[ORM\Column(length: 255, nullable: true)]
    private ?string $prenetud = null;

    #[ORM\Column(length: 255, nullable: true)]
    private ?string $genretud = null;

    #[ORM\Column(length: 255, nullable: true)]
    private ?string $nationalite = null;

    #[ORM\Column(length: 255, nullable: true)]
    private ?string $numactedenaiss = null;

    #[ORM\Column(length: 255, nullable: true)]
    private ?string $statut = null;

    #[ORM\Column(length: 255, nullable: true)]
    private ?string $nompere = null;

    #[ORM\Column(length: 255, nullable: true)]
    private ?string $prenompere = null;

    #[ORM\Column(length: 255, nullable: true)]
    private ?string $professionpere = null;

    #[ORM\Column(length: 255, nullable: true)]
    private ?string $adressepere = null;

    #[ORM\Column(length: 255, nullable: true)]
    private ?string $domicilepere = null;

    #[ORM\Column(length: 255, nullable: true)]
    private ?string $teldomicilpere = null;

    #[ORM\Column(length: 255, nullable: true)]
    private ?string $telbureaupere = null;

    #[ORM\Column(length: 255, nullable: true)]
    private ?string $celpere = null;

    #[ORM\Column(length: 255, nullable: true)]
    private ?string $nommere = null;

    #[ORM\Column(length: 255, nullable: true)]
    private ?string $prenommere = null;

    #[ORM\Column(length: 255, nullable: true)]
    private ?string $adressemere = null;

    #[ORM\Column(length: 255, nullable: true)]
    private ?string $domicilemere = null;

    #[ORM\Column(length: 255, nullable: true)]
    private ?string $teldomicilemere = null;

    #[ORM\Column(length: 255, nullable: true)]
    private ?string $telbureaumere = null;

    #[ORM\Column(length: 255, nullable: true)]
    private ?string $celmere = null;

    #[ORM\Column(length: 255, nullable: true)]
    private ?string $nomcorrespondant = null;

    #[ORM\Column(length: 255, nullable: true)]
    private ?string $penomcorrespondant = null;

    #[ORM\Column(length: 255, nullable: true)]
    private ?string $adressecorrespondant = null;

    #[ORM\Column(length: 255, nullable: true)]
    private ?string $domicilecorrespondant = null;

    #[ORM\Column(length: 255, nullable: true)]
    private ?string $teldomicilecorresp = null;

    #[ORM\Column(length: 255, nullable: true)]
    private ?string $telbureaucorresp = null;

    #[ORM\Column(length: 255, nullable: true)]
    private ?string $celcorrespondant = null;

    #[ORM\Column(length: 255, nullable: true)]
    private ?string $matpc = null;

    #[ORM\Column(length: 255, nullable: true)]
    private ?string $bac = null;

    #[ORM\Column(length: 255, nullable: true)]
    private ?string $annee = null;

    #[ORM\Column(length: 255, nullable: true)]
    private ?string $domicile = null;

    #[ORM\Column(length: 255, nullable: true)]
    private ?string $adresseetud = null;

    #[ORM\Column(length: 255, nullable: true)]
    private ?string $lieutravailpere = null;

    #[ORM\Column(length: 255, nullable: true)]
    private ?string $lieutravailmere = null;

    #[ORM\Column(length: 255, nullable: true)]
    private ?string $lieutravailcorresp = null;

    #[ORM\Column(length: 255, nullable: true)]
    private ?string $telbur = null;

    #[ORM\Column(length: 255, nullable: true)]
    private ?string $telext = null;

    #[ORM\Column(length: 255, nullable: true)]
    private ?string $matnat = null;

    #[ORM\Column(length: 255, nullable: true)]
    private ?string $numtransfert = null;

    #[ORM\Column(length: 255, nullable: true)]
    private ?string $numsebo = null;

    #[ORM\Column(length: 255, nullable: true)]
    private ?string $ancienmat = null;

    

    #[ORM\Column(length: 255, nullable: true)]
    private ?string $iddossier = null;

    #[ORM\Column(length: 255, nullable: true)]
    private ?string $piece1 = null;

    #[ORM\Column(length: 255, nullable: true)]
    private ?string $piece2 = null;

    #[ORM\Column(length: 255, nullable: true)]
    private ?string $piece3 = null;

    #[ORM\Column(length: 255, nullable: true)]
    private ?string $piece4 = null;

    #[ORM\Column(length: 255, nullable: true)]
    private ?string $piece5 = null;

    #[ORM\Column(type: Types::DATE_MUTABLE, nullable: true)]
    private ?\DateTimeInterface $datedepotdoss = null;

    #[ORM\Column(length: 255, nullable: true)]
    private ?string $anneeobtentionbac = null;

    #[ORM\Column(length: 255, nullable: true)]
    private ?string $contactetud = null;

    #[ORM\Column(length: 255, nullable: true)]
    private ?string $professionmere = null;

    #[ORM\Column(length: 255, nullable: true)]
    private ?string $professioncorresp = null;

    #[ORM\Column(nullable: true)]
    private ?bool $inscrire = null;

    #[ORM\Column(nullable: true)]
    private ?int $siteiua = null;

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getCodetab(): ?string
    {
        return $this->codetab;
    }

    public function setCodetab(?string $codetab): static
    {
        $this->codetab = $codetab;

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

    public function getDatnaissetud(): ?\DateTimeInterface
    {
        return $this->datnaissetud;
    }

    public function setDatnaissetud(?\DateTimeInterface $datnaissetud): static
    {
        $this->datnaissetud = $datnaissetud;

        return $this;
    }

    public function getLnaissetud(): ?string
    {
        return $this->lnaissetud;
    }

    public function setLnaissetud(?string $lnaissetud): static
    {
        $this->lnaissetud = $lnaissetud;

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

    public function getGenretud(): ?string
    {
        return $this->genretud;
    }

    public function setGenretud(?string $genretud): static
    {
        $this->genretud = $genretud;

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

    public function getNumactedenaiss(): ?string
    {
        return $this->numactedenaiss;
    }

    public function setNumactedenaiss(?string $numactedenaiss): static
    {
        $this->numactedenaiss = $numactedenaiss;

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

    public function getNompere(): ?string
    {
        return $this->nompere;
    }

    public function setNompere(?string $nompere): static
    {
        $this->nompere = $nompere;

        return $this;
    }

    public function getPrenompere(): ?string
    {
        return $this->prenompere;
    }

    public function setPrenompere(?string $prenompere): static
    {
        $this->prenompere = $prenompere;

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

    public function getAdressepere(): ?string
    {
        return $this->adressepere;
    }

    public function setAdressepere(?string $adressepere): static
    {
        $this->adressepere = $adressepere;

        return $this;
    }

    public function getDomicilepere(): ?string
    {
        return $this->domicilepere;
    }

    public function setDomicilepere(?string $domicilepere): static
    {
        $this->domicilepere = $domicilepere;

        return $this;
    }

    public function getTeldomicilpere(): ?string
    {
        return $this->teldomicilpere;
    }

    public function setTeldomicilpere(?string $teldomicilpere): static
    {
        $this->teldomicilpere = $teldomicilpere;

        return $this;
    }

    public function getTelbureaupere(): ?string
    {
        return $this->telbureaupere;
    }

    public function setTelbureaupere(?string $telbureaupere): static
    {
        $this->telbureaupere = $telbureaupere;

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

    public function getPrenommere(): ?string
    {
        return $this->prenommere;
    }

    public function setPrenommere(?string $prenommere): static
    {
        $this->prenommere = $prenommere;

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

    public function getDomicilemere(): ?string
    {
        return $this->domicilemere;
    }

    public function setDomicilemere(?string $domicilemere): static
    {
        $this->domicilemere = $domicilemere;

        return $this;
    }

    public function getTeldomicilemere(): ?string
    {
        return $this->teldomicilemere;
    }

    public function setTeldomicilemere(?string $teldomicilemere): static
    {
        $this->teldomicilemere = $teldomicilemere;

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

    public function getCelmere(): ?string
    {
        return $this->celmere;
    }

    public function setCelmere(?string $celmere): static
    {
        $this->celmere = $celmere;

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

    public function getPenomcorrespondant(): ?string
    {
        return $this->penomcorrespondant;
    }

    public function setPenomcorrespondant(?string $penomcorrespondant): static
    {
        $this->penomcorrespondant = $penomcorrespondant;

        return $this;
    }

    public function getAdressecorrespondant(): ?string
    {
        return $this->adressecorrespondant;
    }

    public function setAdressecorrespondant(?string $adressecorrespondant): static
    {
        $this->adressecorrespondant = $adressecorrespondant;

        return $this;
    }

    public function getDomicilecorrespondant(): ?string
    {
        return $this->domicilecorrespondant;
    }

    public function setDomicilecorrespondant(?string $domicilecorrespondant): static
    {
        $this->domicilecorrespondant = $domicilecorrespondant;

        return $this;
    }

    public function getTeldomicilecorresp(): ?string
    {
        return $this->teldomicilecorresp;
    }

    public function setTeldomicilecorresp(?string $teldomicilecorresp): static
    {
        $this->teldomicilecorresp = $teldomicilecorresp;

        return $this;
    }

    public function getTelbureaucorresp(): ?string
    {
        return $this->telbureaucorresp;
    }

    public function setTelbureaucorresp(?string $telbureaucorresp): static
    {
        $this->telbureaucorresp = $telbureaucorresp;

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

    public function getAnnee(): ?string
    {
        return $this->annee;
    }

    public function setAnnee(?string $annee): static
    {
        $this->annee = $annee;

        return $this;
    }

    public function getDomicile(): ?string
    {
        return $this->domicile;
    }

    public function setDomicile(?string $domicile): static
    {
        $this->domicile = $domicile;

        return $this;
    }

    public function getAdresseetud(): ?string
    {
        return $this->adresseetud;
    }

    public function setAdresseetud(?string $adresseetud): static
    {
        $this->adresseetud = $adresseetud;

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

    public function getLieutravailmere(): ?string
    {
        return $this->lieutravailmere;
    }

    public function setLieutravailmere(?string $lieutravailmere): static
    {
        $this->lieutravailmere = $lieutravailmere;

        return $this;
    }

    public function getLieutravailcorresp(): ?string
    {
        return $this->lieutravailcorresp;
    }

    public function setLieutravailcorresp(?string $lieutravailcorresp): static
    {
        $this->lieutravailcorresp = $lieutravailcorresp;

        return $this;
    }

    public function getTelbur(): ?string
    {
        return $this->telbur;
    }

    public function setTelbur(?string $telbur): static
    {
        $this->telbur = $telbur;

        return $this;
    }

    public function getTelext(): ?string
    {
        return $this->telext;
    }

    public function setTelext(?string $telext): static
    {
        $this->telext = $telext;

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

    public function getNumtransfert(): ?string
    {
        return $this->numtransfert;
    }

    public function setNumtransfert(?string $numtransfert): static
    {
        $this->numtransfert = $numtransfert;

        return $this;
    }

    public function getNumsebo(): ?string
    {
        return $this->numsebo;
    }

    public function setNumsebo(?string $numsebo): static
    {
        $this->numsebo = $numsebo;

        return $this;
    }

    public function getAncienmat(): ?string
    {
        return $this->ancienmat;
    }

    public function setAncienmat(?string $ancienmat): static
    {
        $this->ancienmat = $ancienmat;

        return $this;
    }

    public function getIddossier(): ?string
    {
        return $this->iddossier;
    }

    public function setIddossier(?string $iddossier): static
    {
        $this->iddossier = $iddossier;

        return $this;
    }

    public function getPiece1(): ?string
    {
        return $this->piece1;
    }

    public function setPiece1(?string $piece1): static
    {
        $this->piece1 = $piece1;

        return $this;
    }

    public function getPiece2(): ?string
    {
        return $this->piece2;
    }

    public function setPiece2(?string $piece2): static
    {
        $this->piece2 = $piece2;

        return $this;
    }

    public function getPiece3(): ?string
    {
        return $this->piece3;
    }

    public function setPiece3(?string $piece3): static
    {
        $this->piece3 = $piece3;

        return $this;
    }

    public function getPiece4(): ?string
    {
        return $this->piece4;
    }

    public function setPiece4(?string $piece4): static
    {
        $this->piece4 = $piece4;

        return $this;
    }

    public function getPiece5(): ?string
    {
        return $this->piece5;
    }

    public function setPiece5(?string $piece5): static
    {
        $this->piece5 = $piece5;

        return $this;
    }

    public function getDatedepotdoss(): ?\DateTimeInterface
    {
        return $this->datedepotdoss;
    }

    public function setDatedepotdoss(?\DateTimeInterface $datedepotdoss): static
    {
        $this->datedepotdoss = $datedepotdoss;

        return $this;
    }

    public function getAnneeobtentionbac(): ?string
    {
        return $this->anneeobtentionbac;
    }

    public function setAnneeobtentionbac(?string $anneeobtentionbac): static
    {
        $this->anneeobtentionbac = $anneeobtentionbac;

        return $this;
    }

    public function getContactetud(): ?string
    {
        return $this->contactetud;
    }

    public function setContactetud(?string $contactetud): static
    {
        $this->contactetud = $contactetud;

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

    public function getProfessioncorresp(): ?string
    {
        return $this->professioncorresp;
    }

    public function setProfessioncorresp(?string $professioncorresp): static
    {
        $this->professioncorresp = $professioncorresp;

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
