<?php

namespace App\Entity;

use App\Repository\CommentaireRepository;
use Doctrine\DBAL\Types\Types;
use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity(repositoryClass: CommentaireRepository::class)]
class Commentaire
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\Column(length: 20)]
    private ?string $nomc = null;

    #[ORM\Column(length: 255)]
    private ?string $contenu = null;

    #[ORM\Column(type: Types::DATE_MUTABLE)]
    private ?\DateTime $date = null;

    #[ORM\ManyToOne(targetEntity: Personne::class, inversedBy: 'commentaires')]
    #[ORM\JoinColumn(name: "fk_pers_id", referencedColumnName: "id", nullable: false)]
    private ?Personne $fk_pers = null;

    #[ORM\ManyToOne(inversedBy: 'commentaires')]
    #[ORM\JoinColumn(name: "fk_peinture_id", referencedColumnName: "id", nullable: false)]
    private ?Peinture $fk_peinture = null;

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getNomc(): ?string
    {
        return $this->nomc;
    }

    public function setNomc(string $nomc): static
    {
        $this->nomc = $nomc;

        return $this;
    }

    public function getContenu(): ?string
    {
        return $this->contenu;
    }

    public function setContenu(string $contenu): static
    {
        $this->contenu = $contenu;

        return $this;
    }

    public function getDate(): ?\DateTime
    {
        return $this->date;
    }

    public function setDate(\DateTime $date): static
    {
        $this->date = $date;

        return $this;
    }

    public function getFkPers(): ?Personne
    {
        return $this->fk_pers;
    }

    public function setFkPers(?Personne $fk_pers): static
    {
        $this->fk_pers = $fk_pers;

        return $this;
    }

    public function getFkPeinture(): ?Peinture
    {
        return $this->fk_peinture;
    }

    public function setFkPeinture(?Peinture $fk_peinture): static
    {
        $this->fk_peinture = $fk_peinture;

        return $this;
    }
    
    public function __toString(): string
    {
        return $this->nomc ?? 'Commentaire';
    }
}
