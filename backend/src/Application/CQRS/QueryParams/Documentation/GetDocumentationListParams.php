<?php

namespace App\Application\CQRS\QueryParams\Documentation;

use App\Application\CQRS\QueryParams\AbstractPaginatedParams;
use App\Infrastructure\Doctrine\Filter\Filters;
use Symfony\Component\HttpFoundation\Request;

class GetDocumentationListParams extends AbstractPaginatedParams
{
    private Filters $filters;
    protected bool $disableCount = false;

    public function __construct(Request $request)
    {
        parent::__construct($request);

        $this->filters = new Filters(
            (array) $request->query->get('filter', []), [
                'name' => 'string',
                'task' => 'string',
                'project' => 'string',
                'username' => false,
                'type' => 'int',
                'status' => 'int',
            ]
        );

        $this->disableCount = $request->query->getBoolean('disableCount', false);
        $this->sortBy = $request->query->get('sortBy');
        $this->sortOrder = $request->query->get('sortOrder');
    }

    public function getFilters(): Filters
    {
        return $this->filters;
    }

    public function isDisableCount(): bool
    {
        return $this->disableCount;
    }

    public function getSortBy(): ?string
    {
        return $this->sortBy;
    }

    public function getSortOrder(): ?string
    {
        return $this->sortOrder;
    }

    public function getUserPermissions(): array
    {
        return $this->profile?->getPermissions();
    }
}