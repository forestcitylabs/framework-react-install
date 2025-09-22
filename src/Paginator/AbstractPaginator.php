<?php

declare(strict_types=1);

namespace Application\Paginator;

use ForestCityLabs\Framework\GraphQL\Attribute as GraphQL;
use Pagerfanta\Pagerfanta;

abstract class AbstractPaginator
{
    public function __construct(protected Pagerfanta $pager)
    {
    }

    #[GraphQL\Field(name: 'per_page')]
    public function getMaxPerPage(): int
    {
        return (int) $this->pager->getMaxPerPage();
    }

    #[GraphQL\Field(name: 'current_page')]
    public function getCurrentPage(): int
    {
        return (int) $this->pager->getCurrentPage();
    }

    #[GraphQL\Field(name: 'max_pages')]
    public function getNbPages(): int
    {
        return (int) $this->pager->getNbPages();
    }

    abstract public function currentPageResults(): iterable;

    #[GraphQL\Field(name: 'has_next')]
    public function hasNextPage(): bool
    {
        return $this->pager->hasNextPage();
    }

    #[GraphQL\Field(name: 'has_previous')]
    public function hasPreviousPage(): bool
    {
        return $this->pager->hasPreviousPage();
    }
}
