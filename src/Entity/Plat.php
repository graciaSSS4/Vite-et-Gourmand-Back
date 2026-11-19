<?php

namespace App\Entity;

use App\Repository\PlatRepository;
use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\Common\Collections\Collection;
use Doctrine\DBAL\Types\Types;
use Doctrine\ORM\Mapping as ORM;
use symfony\component\Serializer\Attribute\Groups;

#[ORM\Entity(repositoryClass: PlatRepository::class)]
class Plat
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\Column(length: 50)]
    #[Groups(['plat:read'])]
    private ?string $titrePlat = null;

    #[ORM\Column(type: Types::BLOB)]
    #[Groups(['plat:read'])]
    private mixed $photo = null;

    /**
     * @var Collection<int, Allergene>
     */
    #[ORM\ManyToMany(targetEntity: Allergene::class, inversedBy: 'plats')]
    private Collection $allergenes;

    /**
     * @var Collection<int, Menu>
     */
    #[ORM\ManyToMany(targetEntity: Menu::class, mappedBy: 'plats')]
    private Collection $mennus;

    public function __construct()
    {
        $this->allergenes = new ArrayCollection();
        $this->mennus = new ArrayCollection();
    }

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getTitrePlat(): ?string
    {
        return $this->titrePlat;
    }

    public function setTitrePlat(string $titre_plat): static
    {
        $this->titrePlat = $titre_plat;

        return $this;
    }

    public function getPhoto(): mixed
    {
        return $this->photo;
    }

    public function setPhoto(mixed $photo): static
    {
        $this->photo = $photo;

        return $this;
    }

    /**
     * @return Collection<int, Allergene>
     */
    public function getAllergenes(): Collection
    {
        return $this->allergenes;
    }

    public function addAllergene(Allergene $allergene): static
    {
        if (!$this->allergenes->contains($allergene)) {
            $this->allergenes->add($allergene);
        }

        return $this;
    }

    public function removeAllergene(Allergene $allergene): static
    {
        $this->allergenes->removeElement($allergene);

        return $this;
    }

    /**
     * @return Collection<int, Menu>
     */
    public function getMennus(): Collection
    {
        return $this->mennus;
    }

    public function addMennu(Menu $mennu): static
    {
        if (!$this->mennus->contains($mennu)) {
            $this->mennus->add($mennu);
            $mennu->addPlat($this);
        }

        return $this;
    }

    public function removeMennu(Menu $mennu): static
    {
        if ($this->mennus->removeElement($mennu)) {
            $mennu->removePlat($this);
        }

        return $this;
    }
}
