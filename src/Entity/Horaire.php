<?php

namespace App\Entity;

use App\Repository\HoraireRepository;
use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity(repositoryClass: HoraireRepository::class)]
class Horaire
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\Column(length: 50)]
    private ?string $jour = null;

    #[ORM\Column(length: 50)]
    private ?string $heureOuverture = null;

    #[ORM\Column(length: 50)]
    private ?string $heureFermeture = null;

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getJour(): ?string
    {
        return $this->jour;
    }

    public function setJour(string $jour): static
    {
        $this->jour = $jour;

        return $this;
    }

    public function getheureOuverture(): ?string
    {
        return $this->heureOuverture;
    }

    public function setheureOuverture(string $heure_ouverture): static
    {
        $this->heureOuverture = $heure_ouverture;

        return $this;
    }

    public function getheureFermeture(): ?string
    {
        return $this->heureFermeture;
    }

    public function setheureFermeture(string $heure_fermeture): static
    {
        $this->heureFermeture = $heure_fermeture;

        return $this;
    }
}
