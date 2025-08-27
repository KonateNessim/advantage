<?php

namespace App\Entity;

use App\Repository\PartenaireRepository;
use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\Common\Collections\Collection;
use Doctrine\DBAL\Types\Types;
use Doctrine\ORM\Mapping as ORM;
use Symfony\Component\Serializer\Annotation\Groups;

#[ORM\Entity(repositoryClass: PartenaireRepository::class)]
class Partenaire
{
  use TraitEntity;

    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    #[Groups(["group_partenaire","group_avantage"])]
    private ?int $id = null;

    #[ORM\Column(length: 255)]
    #[Groups(["group_partenaire","group_avantage"])]
    private ?string $nomEnseigne = null;

    #[ORM\Column(length: 255)]
    #[Groups(["group_partenaire"])]
    private ?string $raisonSociale = null;



    #[ORM\ManyToOne(cascade: ["persist"], fetch: "EAGER")]
    #[ORM\JoinColumn(nullable: true)]
    #[Groups(["fichier", "group_partenaire","group_avantage"])]
    private ?Fichier $logo = null;

    #[ORM\Column(type: Types::TEXT,nullable: true)]
    #[Groups(["group_partenaire","group_avantage"])]
    private ?string $descriptionActivite = null;

    #[ORM\Column(length: 255, nullable: true)]
    #[Groups(["group_partenaire"])]
    private ?string $adresse = null;

    #[ORM\Column(length: 255, nullable: true)]
    #[Groups(["group_partenaire","group_avantage"])]
    private ?string $siteWeb = null;

    #[ORM\Column(length: 255, nullable: true)]
    #[Groups(["group_partenaire","group_avantage"])]
    private ?string $faceBook = null;

    #[ORM\Column(length: 255, nullable: true)]
    #[Groups(["group_partenaire","group_avantage"])]
    private ?string $instagram = null;

    #[ORM\Column(length: 255, nullable: true)]
    #[Groups(["group_partenaire","group_avantage"])]
    private ?string $horaires = null;

    #[ORM\Column(length: 255, nullable: true)]
    #[Groups(["group_partenaire","group_avantage"])]
    private ?string $nomResponsable = null;

    #[ORM\Column(length: 255, nullable: true)]
    #[Groups(["group_partenaire","group_avantage"])]
    private ?string $emailResponsable = null;

    #[ORM\Column(length: 255, nullable: true)]
    #[Groups(["group_partenaire","group_avantage"])]
    private ?string $telResponsable = null;

    #[ORM\Column(length: 255, nullable: true)]
    #[Groups(["group_partenaire","group_avantage"])]
    private ?string $fonction = null;

    #[ORM\Column(length: 255, nullable: true)]
    #[Groups(["group_partenaire","group_avantage"])]
    private ?string $nom = null;

    /**
     * @var Collection<int, Avantage>
     */
    #[ORM\OneToMany(targetEntity: Avantage::class, mappedBy: 'partenaire')]
    private Collection $avantages;

    public function __construct()
    {
        $this->avantages = new ArrayCollection();
    }

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getNomEnseigne(): ?string
    {
        return $this->nomEnseigne;
    }

    public function setNomEnseigne(string $nomEnseigne): static
    {
        $this->nomEnseigne = $nomEnseigne;

        return $this;
    }

    public function getRaisonSociale(): ?string
    {
        return $this->raisonSociale;
    }

    public function setRaisonSociale(string $raisonSociale): static
    {
        $this->raisonSociale = $raisonSociale;

        return $this;
    }

    public function getLogo(): ?Fichier
    {
        return $this->logo;
    }

    public function setLogo(Fichier $logo): static
    {
        $this->logo = $logo;

        return $this;
    }

    public function getDescriptionActivite(): ?string
    {
        return $this->descriptionActivite;
    }

    public function setDescriptionActivite(string $descriptionActivite): static
    {
        $this->descriptionActivite = $descriptionActivite;

        return $this;
    }

    public function getAdresse(): ?string
    {
        return $this->adresse;
    }

    public function setAdresse(string $adresse): static
    {
        $this->adresse = $adresse;

        return $this;
    }

    public function getSiteWeb(): ?string
    {
        return $this->siteWeb;
    }

    public function setSiteWeb(?string $siteWeb): static
    {
        $this->siteWeb = $siteWeb;

        return $this;
    }

    public function getFaceBook(): ?string
    {
        return $this->faceBook;
    }

    public function setFaceBook(?string $faceBook): static
    {
        $this->faceBook = $faceBook;

        return $this;
    }

    public function getInstagram(): ?string
    {
        return $this->instagram;
    }

    public function setInstagram(?string $instagram): static
    {
        $this->instagram = $instagram;

        return $this;
    }

    public function getHoraires(): ?string
    {
        return $this->horaires;
    }

    public function setHoraires(?string $horaires): static
    {
        $this->horaires = $horaires;

        return $this;
    }

    public function getNomResponsable(): ?string
    {
        return $this->nomResponsable;
    }

    public function setNomResponsable(?string $nomResponsable): static
    {
        $this->nomResponsable = $nomResponsable;

        return $this;
    }

    public function getEmailResponsable(): ?string
    {
        return $this->emailResponsable;
    }

    public function setEmailResponsable(?string $emailResponsable): static
    {
        $this->emailResponsable = $emailResponsable;

        return $this;
    }

    public function getTelResponsable(): ?string
    {
        return $this->telResponsable;
    }

    public function setTelResponsable(?string $telResponsable): static
    {
        $this->telResponsable = $telResponsable;

        return $this;
    }

    public function getFonction(): ?string
    {
        return $this->fonction;
    }

    public function setFonction(?string $fonction): static
    {
        $this->fonction = $fonction;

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

    /**
     * @return Collection<int, Avantage>
     */
    public function getAvantages(): Collection
    {
        return $this->avantages;
    }

    public function addAvantage(Avantage $avantage): static
    {
        if (!$this->avantages->contains($avantage)) {
            $this->avantages->add($avantage);
            $avantage->setPartenaire($this);
        }

        return $this;
    }

    public function removeAvantage(Avantage $avantage): static
    {
        if ($this->avantages->removeElement($avantage)) {
            // set the owning side to null (unless already changed)
            if ($avantage->getPartenaire() === $this) {
                $avantage->setPartenaire(null);
            }
        }

        return $this;
    }
}
