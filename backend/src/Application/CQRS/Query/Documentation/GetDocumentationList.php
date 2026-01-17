<?php

namespace App\Application\CQRS\Query\Documentation;

use App\Application\CQRS\QueryParams\Documentation\GetDocumentationListParams;
use App\Application\CQRS\QueryResult\CountedResult;
use App\Domain\Repository\DocumentationRepositoryInterface;
use App\Infrastructure\Doctrine\Filter\Filters;

class GetDocumentationList
{
    public function __construct(
        private DocumentationRepositoryInterface $documentationRepository,
    ) {
    }

    public function query(GetDocumentationListParams $params): CountedResult|array
    {
        $userId = $params->getUser()?->getUserId();
        $userPermissions = $params->getUserPermissions();

        if ($params->isDisableCount()) {
            return $this->documentationRepository->getList(
                $params->getFilters(),
                $params->getOffset(),
                $params->getPageSize(),
                $userId,
                $userPermissions,
                $params->getSortBy(),
                $params->getSortOrder(),
            );
        }

        return new CountedResult(
            $this->documentationRepository->count(
                $params->getFilters(),
                $userId,
                $userPermissions
            ),
            $this->documentationRepository->getList(
                $params->getFilters(),
                $params->getOffset(),
                $params->getPageSize(),
                $userId,
                $userPermissions,
                $params->getSortBy(),
                $params->getSortOrder(),
            )
        );
    }

    public function queryFiltr(Filters $filters): CountedResult|array
    {
        $userId = $params->getUser()?->getUserId();
        $userPermissions = $profile->getPermissions();


        return $this->documentationRepository->getList(
            $filters,
           0,
           999,
            $userPermissions,
        );

    }
}