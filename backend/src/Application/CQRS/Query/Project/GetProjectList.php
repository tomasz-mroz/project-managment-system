<?php

namespace App\Application\CQRS\Query\Project;

// use App\Application\Cqrs\QueryParams\Note\GetNoteListParams;
// use App\Application\Cqrs\QueryResult\CountedResult;
// use App\Domain\Repository\NoteRepositoryInterface;
// use App\Infrastructure\Api\Sso\Model\Profile;
// use App\Infrastructure\Doctrine\Filter\Filters;

class GetProjectList
{
//     public function __construct(
//         private NoteRepositoryInterface $noteRepository,
//     ) {
//     }

//     public function query(GetNoteListParams $params): CountedResult|array
//     {
//         $userId = $params->getProfile()?->getUserId();
//         $userPermissions = $params->getUserPermissions();

//         if ($params->isDisableCount()) {
//             return $this->noteRepository->getList(
//                 $params->getFilters(),
//                 $params->getOffset(),
//                 $params->getPageSize(),
//                 $params->getProfile()?->getRegionalId(),
//                 $userId,
//                 $userPermissions,
//                 $params->getSortBy(),
//                 $params->getSortOrder(),
//             );
//         }

//         return new CountedResult(
//             $this->noteRepository->count(
//                 $params->getFilters(),
//                 $params->getProfile()?->getRegionalId(),
//                 $userId,
//                 $userPermissions
//             ),
//             $this->noteRepository->getList(
//                 $params->getFilters(),
//                 $params->getOffset(),
//                 $params->getPageSize(),
//                 $params->getProfile()?->getRegionalId(),
//                 $userId,
//                 $userPermissions,
//                 $params->getSortBy(),
//                 $params->getSortOrder(),
//             )
//         );
//     }

//     public function queryFiltr(Filters $filters, Profile $profile   ): CountedResult|array
//     {
//         $userId = $profile->getUserId();
//         $userPermissions = $profile->getPermissions();


//         return $this->noteRepository->getList(
//             $filters,
//            0,
//            999,
//             $profile->getRegionalId(),
//             $userId,
//             $userPermissions,
//         );

//     }
}
