<?php

namespace App\Entity;

use App\Repository\PerformedRepository;
use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity(repositoryClass: PerformedRepository::class)]
#[ORM\HasLifecycleCallbacks]
class Performed
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\Column(length: 45)]
    private string $ip = '';

    #[ORM\Column]
    private \DateTimeImmutable $createdAt;

    #[ORM\ManyToOne(targetEntity: Sound::class, inversedBy: 'performeds')]
    #[ORM\JoinColumn(nullable: false)]
    private ?Sound $sound = null;

    public function __construct()
    {
        $this->createdAt = new \DateTimeImmutable();
    }

    public function getId(): ?int { return $this->id; }

    public function getIp(): string { return $this->ip; }
    public function setIp(string $ip): static { $this->ip = $ip; return $this; }

    public function getCreatedAt(): \DateTimeImmutable { return $this->createdAt; }

    public function getSound(): ?Sound { return $this->sound; }
    public function setSound(?Sound $sound): static { $this->sound = $sound; return $this; }
}
