<?php

namespace App\Entity;

use App\Repository\PrestationRepository;
use Doctrine\ORM\Mapping as ORM;
use Symfony\Component\Serializer\Attribute\Groups;

#[ORM\Entity(repositoryClass: PrestationRepository::class)]
class Prestation
{ use TraitEntity;
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    #[Groups(["group_prestation"])]
    private ?int $id = null;

    #[ORM\ManyToOne(inversedBy: 'prestations')]
    #[Groups(["group_prestation"])]
    private ?Avantage $avantage = null;

    #[ORM\Column(length: 255)]
    #[Groups(["group_prestation"])]
    private ?string $pourcentage = null;

    #[ORM\Column(length: 255)]
    #[Groups(["group_prestation"])]
    private ?string $identifiantClient = null;

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getAvantage(): ?Avantage
    {
        return $this->avantage;
    }

    public function setAvantage(?Avantage $avantage): static
    {
        $this->avantage = $avantage;

        return $this;
    }

    public function getPourcentage(): ?string
    {
        return $this->pourcentage;
    }

    public function setPourcentage(string $pourcentage): static
    {
        $this->pourcentage = $pourcentage;

        return $this;
    }

    public function getIdentifiantClient(): ?string
    {
        return $this->identifiantClient;
    }

    public function setIdentifiantClient(string $identifiantClient): static
    {
        $this->identifiantClient = $identifiantClient;

        return $this;
    }
}
