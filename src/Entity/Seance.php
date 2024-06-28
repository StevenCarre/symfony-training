<?php

namespace App\Entity;

use ApiPlatform\Metadata\ApiResource;
use ApiPlatform\Metadata\GetCollection;
use App\Api\DTO\SeanceDTO;
use App\Api\Provider\SeanceProvider;
use App\Repository\SeanceRepository;
use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\Common\Collections\Collection;
use Doctrine\DBAL\Types\Types;
use Doctrine\ORM\Mapping as ORM;
use Symfony\Component\Serializer\Annotation\Groups;
use Symfony\Component\Serializer\Attribute\SerializedName;

#[ORM\Entity(repositoryClass: SeanceRepository::class)]
#[ApiResource(
    operations: [
            new GetCollection(
                paginationItemsPerPage: 2,
                output: SeanceDTO::class,
                provider: SeanceProvider::class
        ),
    ],
//    normalizationContext: ['groups'=>['seance:read']]
)]
class Seance
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\ManyToOne(inversedBy: 'seances')]
    #[ORM\JoinColumn(nullable: false)]
    #[Groups(['seance:read'])]
    private ?Groupe $groupe = null;

    #[ORM\Column(type: Types::DATETIME_IMMUTABLE)]
    #[Groups(['seance:read'])]
    private ?\DateTimeImmutable $debut = null;

    /**
     * @var Collection<int, Participation>
     */
    #[ORM\OneToMany(targetEntity: Participation::class, mappedBy: 'seance', orphanRemoval: true)]
    private Collection $participations;

    public function __construct()
    {
        $this->participations = new ArrayCollection();
    }

    #[Groups(['seance:read'])]
    #[SerializedName('groupe')]
    public function getNomGroupe(): string
    {
        return $this->groupe->getNom();
    }

    #[Groups(['seance:read'])]
    #[SerializedName('support')]
    public function getNomSupport(): string
    {
        return $this->groupe->getSupport()->getNom();
    }

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getGroupe(): ?Groupe
    {
        return $this->groupe;
    }

    public function setGroupe(?Groupe $groupe): static
    {
        $this->groupe = $groupe;

        return $this;
    }

    public function getDebut(): ?\DateTimeImmutable
    {
        return $this->debut;
    }

    public function setDebut(\DateTimeImmutable $debut): static
    {
        $this->debut = $debut;

        return $this;
    }

    /**
     * @return Collection<int, Participation>
     */
    public function getParticipations(): Collection
    {
        return $this->participations;
    }

    public function addParticipation(Participation $participation): static
    {
        if (!$this->participations->contains($participation)) {
            $this->participations->add($participation);
            $participation->setSeance($this);
        }

        return $this;
    }

    public function removeParticipation(Participation $participation): static
    {
        if ($this->participations->removeElement($participation)) {
            // set the owning side to null (unless already changed)
            if ($participation->getSeance() === $this) {
                $participation->setSeance(null);
            }
        }

        return $this;
    }

    public function getParticipation(Adherent $adherent):?Participation
    {
        $participation = $this->participations->findFirst(function($key,$participation) use ($adherent){
            return $participation->getAdherent()===$adherent;
        });
        return $participation;
    }
}
