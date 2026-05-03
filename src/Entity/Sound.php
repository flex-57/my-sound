<?php

namespace App\Entity;

use App\Repository\SoundRepository;
use Cocur\Slugify\Slugify;
use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\Common\Collections\Collection;
use Doctrine\ORM\Mapping as ORM;
use Symfony\Bridge\Doctrine\Validator\Constraints\UniqueEntity;
use Symfony\Component\Validator\Constraints as Assert;

#[ORM\Entity(repositoryClass: SoundRepository::class)]
#[ORM\HasLifecycleCallbacks]
#[UniqueEntity(fields: ['title'], message: 'Un son avec ce titre existe déjà.')]
class Sound
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\Column(length: 255, unique: true)]
    #[Assert\NotBlank(message: 'Le titre est obligatoire.')]
    private string $title = '';

    #[ORM\Column(length: 255, unique: true)]
    private string $slug = '';

    #[ORM\Column(length: 10)]
    private string $extension = '';

    #[ORM\Column(length: 255)]
    private string $filename = '';

    #[ORM\Column]
    private \DateTimeImmutable $createdAt;

    #[ORM\Column(options: ['default' => 0])]
    private int $played = 0;

    #[ORM\ManyToOne(targetEntity: User::class, inversedBy: 'sounds')]
    #[ORM\JoinColumn(nullable: false)]
    private ?User $author = null;

    #[ORM\OneToMany(targetEntity: Comment::class, mappedBy: 'sound', orphanRemoval: true)]
    private Collection $comments;

    #[ORM\OneToMany(targetEntity: Like::class, mappedBy: 'sound', orphanRemoval: true)]
    private Collection $likes;

    #[ORM\OneToMany(targetEntity: Dislike::class, mappedBy: 'sound', orphanRemoval: true)]
    private Collection $dislikes;

    #[ORM\OneToMany(targetEntity: Favoris::class, mappedBy: 'sound', orphanRemoval: true)]
    private Collection $favoris;

    #[ORM\OneToMany(targetEntity: Performed::class, mappedBy: 'sound', orphanRemoval: true)]
    private Collection $performeds;

    public function __construct()
    {
        $this->createdAt = new \DateTimeImmutable();
        $this->comments = new ArrayCollection();
        $this->likes = new ArrayCollection();
        $this->dislikes = new ArrayCollection();
        $this->favoris = new ArrayCollection();
        $this->performeds = new ArrayCollection();
    }

    #[ORM\PrePersist]
    #[ORM\PreUpdate]
    public function initializeSlug(): void
    {
        if (empty($this->slug)) {
            $this->slug = (new Slugify())->slugify($this->title);
        }
    }

    public function isLikedByUser(User $user): bool
    {
        foreach ($this->likes as $like) {
            if ($like->getUser() === $user) {
                return true;
            }
        }
        return false;
    }

    public function isDislikedByUser(User $user): bool
    {
        foreach ($this->dislikes as $dislike) {
            if ($dislike->getUser() === $user) {
                return true;
            }
        }
        return false;
    }

    public function isVotedByUser(User $user): bool
    {
        return $this->isLikedByUser($user) || $this->isDislikedByUser($user);
    }

    public function isCommentedByUser(User $user): bool
    {
        foreach ($this->comments as $comment) {
            if ($comment->getAuthor() === $user) {
                return true;
            }
        }
        return false;
    }

    public function isFavorisedByUser(User $user): bool
    {
        foreach ($this->favoris as $favori) {
            if ($favori->getUser() === $user) {
                return true;
            }
        }
        return false;
    }

    public function isPerformedByIp(string $ip, int $cooldownSeconds = 1800): bool
    {
        $threshold = new \DateTimeImmutable("-{$cooldownSeconds} seconds");
        foreach ($this->performeds as $performed) {
            if ($performed->getIp() === $ip && $performed->getCreatedAt() > $threshold) {
                return true;
            }
        }
        return false;
    }

    public function getId(): ?int { return $this->id; }

    public function getTitle(): string { return $this->title; }
    public function setTitle(string $title): static { $this->title = $title; return $this; }

    public function getSlug(): string { return $this->slug; }
    public function setSlug(string $slug): static { $this->slug = $slug; return $this; }

    public function getExtension(): string { return $this->extension; }
    public function setExtension(string $extension): static { $this->extension = $extension; return $this; }

    public function getFilename(): string { return $this->filename; }
    public function setFilename(string $filename): static { $this->filename = $filename; return $this; }

    public function getCreatedAt(): \DateTimeImmutable { return $this->createdAt; }

    public function getPlayed(): int { return $this->played; }
    public function setPlayed(int $played): static { $this->played = $played; return $this; }
    public function incrementPlayed(): static { ++$this->played; return $this; }

    public function getAuthor(): ?User { return $this->author; }
    public function setAuthor(?User $author): static { $this->author = $author; return $this; }

    public function getComments(): Collection { return $this->comments; }
    public function addComment(Comment $comment): static
    {
        if (!$this->comments->contains($comment)) {
            $this->comments->add($comment);
            $comment->setSound($this);
        }
        return $this;
    }
    public function removeComment(Comment $comment): static
    {
        if ($this->comments->removeElement($comment) && $comment->getSound() === $this) {
            $comment->setSound(null);
        }
        return $this;
    }

    public function getLikes(): Collection { return $this->likes; }
    public function addLike(Like $like): static
    {
        if (!$this->likes->contains($like)) {
            $this->likes->add($like);
            $like->setSound($this);
        }
        return $this;
    }
    public function removeLike(Like $like): static
    {
        $this->likes->removeElement($like);
        return $this;
    }

    public function getDislikes(): Collection { return $this->dislikes; }
    public function addDislike(Dislike $dislike): static
    {
        if (!$this->dislikes->contains($dislike)) {
            $this->dislikes->add($dislike);
            $dislike->setSound($this);
        }
        return $this;
    }
    public function removeDislike(Dislike $dislike): static
    {
        $this->dislikes->removeElement($dislike);
        return $this;
    }

    public function getFavoris(): Collection { return $this->favoris; }
    public function addFavori(Favoris $favori): static
    {
        if (!$this->favoris->contains($favori)) {
            $this->favoris->add($favori);
            $favori->setSound($this);
        }
        return $this;
    }
    public function removeFavori(Favoris $favori): static
    {
        $this->favoris->removeElement($favori);
        return $this;
    }

    public function getPerformeds(): Collection { return $this->performeds; }
    public function addPerformed(Performed $performed): static
    {
        if (!$this->performeds->contains($performed)) {
            $this->performeds->add($performed);
            $performed->setSound($this);
        }
        return $this;
    }
    public function removePerformed(Performed $performed): static
    {
        $this->performeds->removeElement($performed);
        return $this;
    }
}
