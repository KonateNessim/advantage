<?php

namespace App\Entity;

use App\Repository\AvantageRepository;
use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\Common\Collections\Collection;
use Doctrine\ORM\Mapping as ORM;
use Symfony\Component\Serializer\Attribute\Groups;

#[ORM\Entity(repositoryClass: AvantageRepository::class)]
class Avantage
{
  use TraitEntity;
    const ETAT =[
        'actif' => 'Actif',
        'inactif' => 'Inactif'
    ];

    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    #[Groups(["group_avantage","group_prestation"])]
    private ?int $id = null;

    #[ORM\ManyToOne(inversedBy: 'avantages')]
    #[Groups(["group_avantage"])]
    private ?Partenaire $partenaire = null;

    #[ORM\Column(nullable: true)]
    #[Groups(["group_avantage","group_prestation"])]
    private ?\DateTime $dateDebut = null;

    #[ORM\Column(nullable: true)]
    #[Groups(["group_avantage","group_prestation"])]
    private ?\DateTime $dateFin = null;

    #[ORM\Column(length: 255, nullable: true)]
    #[Groups(["group_avantage","group_prestation"])]
    private ?string $etat = null;

    #[ORM\Column(length: 255, nullable: true)]
    #[Groups(["group_avantage","group_prestation"])]
    private ?string $pourcentage = null;

    #[ORM\Column(length: 255)]
    #[Groups(["group_avantage","group_prestation"])]
    private ?string $libelle = null;

    /**
     * @var Collection<int, Prestation>
     */
    #[ORM\OneToMany(targetEntity: Prestation::class, mappedBy: 'avantage')]
    private Collection $prestations;

    public function __construct()
    {
        $this->prestations = new ArrayCollection();
    }

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getPartenaire(): ?Partenaire
    {
        return $this->partenaire;
    }

    public function setPartenaire(?Partenaire $partenaire): static
    {
        $this->partenaire = $partenaire;

        return $this;
    }

    public function getDateDebut(): ?\DateTime
    {
        return $this->dateDebut;
    }

    public function setDateDebut(?\DateTime $dateDebut): static
    {
        $this->dateDebut = $dateDebut;

        return $this;
    }

    public function getDateFin(): ?\DateTime
    {
        return $this->dateFin;
    }

    public function setDateFin(?\DateTime $dateFin): static
    {
        $this->dateFin = $dateFin;

        return $this;
    }

    public function getEtat(): ?string
    {
        return $this->etat;
    }

    public function setEtat(?string $etat): static
    {
        $this->etat = $etat;

        return $this;
    }

    public function getPourcentage(): ?string
    {
        return $this->pourcentage;
    }

    public function setPourcentage(?string $pourcentage): static
    {
        $this->pourcentage = $pourcentage;

        return $this;
    }

    public function getLibelle(): ?string
    {
        return $this->libelle;
    }

    public function setLibelle(string $libelle): static
    {
        $this->libelle = $libelle;

        return $this;
    }

    /**
     * @return Collection<int, Prestation>
     */
    public function getPrestations(): Collection
    {
        return $this->prestations;
    }

    public function addPrestation(Prestation $prestation): static
    {
        if (!$this->prestations->contains($prestation)) {
            $this->prestations->add($prestation);
            $prestation->setAvantage($this);
        }

        return $this;
    }

    public function removePrestation(Prestation $prestation): static
    {
        if ($this->prestations->removeElement($prestation)) {
            // set the owning side to null (unless already changed)
            if ($prestation->getAvantage() === $this) {
                $prestation->setAvantage(null);
            }
        }

        return $this;
    }
}
