<?php

namespace App\Entity;

use App\Repository\EtablissementRepository;
use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\Common\Collections\Collection;
use Symfony\Component\Serializer\Annotation\Groups;
use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity(repositoryClass: EtablissementRepository::class)]
class Etablissement  extends EntityBase
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    #[Groups(["show:liste"])]
    private ?int $id = null;

    #[ORM\Column(length: 10)]
    #[Groups(["show:liste"])]
    private ?string $codeetab = null;

    #[ORM\Column(length: 255)]
    #[Groups(["show:liste"])]
    private ?string $nometab = null;

    #[ORM\Column(length: 255, nullable: true)]
    #[Groups(["show:liste"])]
    private ?string $logoetab = null;

    /**
     * @var Collection<int, Etudiant>
     */
    #[ORM\OneToMany(targetEntity: Etudiant::class, mappedBy: 'codeetabs')]
    private Collection $etudiants;

    /**
     * @var Collection<int, Modalitepaiement>
     */
    #[ORM\OneToMany(targetEntity: Modalitepaiement::class, mappedBy: 'codetab')]
    private Collection $modalitepaiements;

    #[ORM\Column]
    private ?int $siteiua = null;


    public function __construct()
    {
        $this->etudiants = new ArrayCollection();
        $this->modalitepaiements = new ArrayCollection();
    }

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getCodeetab(): ?string
    {
        return $this->codeetab;
    }

    public function setCodeetab(string $codeetab): static
    {
        $this->codeetab = $codeetab;

        return $this;
    }

    public function getNometab(): ?string
    {
        return $this->nometab;
    }

    public function setNometab(string $nometab): static
    {
        $this->nometab = $nometab;

        return $this;
    }

    public function getLogoetab(): ?string
    {
        return $this->logoetab;
    }

    public function setLogoetab(?string $logoetab): static
    {
        $this->logoetab = $logoetab;

        return $this;
    }

    /**
     * @return Collection<int, Etudiant>
     */
    public function getEtudiants(): Collection
    {
        return $this->etudiants;
    }

    public function addEtudiant(Etudiant $etudiant): static
    {
        if (!$this->etudiants->contains($etudiant)) {
            $this->etudiants->add($etudiant);
            $etudiant->setCodeetabs($this);
        }

        return $this;
    }

    public function removeEtudiant(Etudiant $etudiant): static
    {
        if ($this->etudiants->removeElement($etudiant)) {
            // set the owning side to null (unless already changed)
            if ($etudiant->getCodeetabs() === $this) {
                $etudiant->setCodeetabs(null);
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
            $modalitepaiement->setCodetab($this);
        }

        return $this;
    }

    public function removeModalitepaiement(Modalitepaiement $modalitepaiement): static
    {
        if ($this->modalitepaiements->removeElement($modalitepaiement)) {
            // set the owning side to null (unless already changed)
            if ($modalitepaiement->getCodetab() === $this) {
                $modalitepaiement->setCodetab(null);
            }
        }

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
