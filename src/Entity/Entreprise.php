<?php

namespace App\Entity;

use App\Repository\EntrepriseRepository;
use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\Common\Collections\Collection;
use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity(repositoryClass: EntrepriseRepository::class)]
class  Entreprise
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\Column(length: 255)]
    private ?string $designation = null;

    #[ORM\Column(length: 255, nullable: true)]
    private ?string $situationgeo = null;

    #[ORM\Column(length: 70, nullable: true)]
    private ?string $nomgerant = null;

    #[ORM\Column(length: 70, nullable: true)]
    private ?string $prenomgerant = null;

    #[ORM\Column(length: 25, nullable: true)]
    private ?string $telbur = null;

    #[ORM\Column(length: 25, nullable: true)]
    private ?string $celcorrespondant = null;

    #[ORM\Column(length: 255, nullable: true)]
    private ?string $email = null;

    #[ORM\Column(length: 255, nullable: true)]
    private ?string $fonctiongerant = null;

    /**
     * @var Collection<int, Contrat>
     */
    #[ORM\OneToMany(targetEntity: Contrat::class, mappedBy: 'entreprises')]
    private Collection $contrats;



    public function __construct()
    {
        $this->entreprises = new ArrayCollection();
        $this->contrats = new ArrayCollection();
    }

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getDesignation(): ?string
    {
        return $this->designation;
    }

    public function setDesignation(string $designation): static
    {
        $this->designation = $designation;

        return $this;
    }

    public function getSituationgeo(): ?string
    {
        return $this->situationgeo;
    }

    public function setSituationgeo(?string $situationgeo): static
    {
        $this->situationgeo = $situationgeo;

        return $this;
    }

    public function getNomgerant(): ?string
    {
        return $this->nomgerant;
    }

    public function setNomgerant(?string $nomgerant): static
    {
        $this->nomgerant = $nomgerant;

        return $this;
    }

    public function getPrenomgerant(): ?string
    {
        return $this->prenomgerant;
    }

    public function setPrenomgerant(?string $prenomgerant): static
    {
        $this->prenomgerant = $prenomgerant;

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

    public function getCelcorrespondant(): ?string
    {
        return $this->celcorrespondant;
    }

    public function setCelcorrespondant(?string $celcorrespondant): static
    {
        $this->celcorrespondant = $celcorrespondant;

        return $this;
    }

    public function getEmail(): ?string
    {
        return $this->email;
    }

    public function setEmail(?string $email): static
    {
        $this->email = $email;

        return $this;
    }

    public function getFonctiongerant(): ?string
    {
        return $this->fonctiongerant;
    }

    public function setFonctiongerant(?string $fonctiongerant): static
    {
        $this->fonctiongerant = $fonctiongerant;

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
            $contrat->setEntreprises($this);
        }

        return $this;
    }

    public function removeContrat(Contrat $contrat): static
    {
        if ($this->contrats->removeElement($contrat)) {
            // set the owning side to null (unless already changed)
            if ($contrat->getEntreprises() === $this) {
                $contrat->setEntreprises(null);
            }
        }

        return $this;
    }

}
