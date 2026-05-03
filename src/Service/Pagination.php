<?php

namespace App\Service;

use Doctrine\ORM\EntityManagerInterface;

class Pagination
{
    private string $entityClass = '';
    private int $limit = 5;
    private int $currentPage = 1;
    private array $criteria = [];
    private array $order = ['createdAt' => 'DESC'];

    public function __construct(private readonly EntityManagerInterface $em) {}

    public function setEntityClass(string $entityClass): static
    {
        $this->entityClass = $entityClass;
        return $this;
    }

    public function setLimit(int $limit): static
    {
        $this->limit = $limit;
        return $this;
    }

    public function setCurrentPage(int $page): static
    {
        $this->currentPage = $page;
        return $this;
    }

    public function setCriteria(array $criteria): static
    {
        $this->criteria = $criteria;
        return $this;
    }

    public function setOrder(array $order): static
    {
        $this->order = $order;
        return $this;
    }

    public function getData(): array
    {
        return $this->em->getRepository($this->entityClass)->findBy(
            $this->criteria,
            $this->order,
            $this->limit,
            ($this->currentPage - 1) * $this->limit,
        );
    }

    public function getPages(): int
    {
        $total = $this->em->getRepository($this->entityClass)->count($this->criteria);
        return (int) ceil($total / $this->limit);
    }

    public function getCurrentPage(): int { return $this->currentPage; }
    public function getLimit(): int { return $this->limit; }
    public function getEntityClass(): string { return $this->entityClass; }
}
