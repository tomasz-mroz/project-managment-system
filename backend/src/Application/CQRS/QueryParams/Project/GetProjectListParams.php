<?php

namespace App\Application\CQRS\QueryParams\Project;

// use App\Application\Cqrs\QueryParams\AbstractPaginatedParams;
// use App\Infrastructure\Api\Sso\Model\Profile;
// use App\Infrastructure\Doctrine\Filter\Filters;
// use Symfony\Component\HttpFoundation\Request;

use App\Application\CQRS\QueryParams\AbstractPaginatedParams;

class GetProjectListParams extends AbstractPaginatedParams
{
//     private Filters $filters;
//     protected bool $disableCount = false;

//     public function __construct(Request $request, private ?Profile $profile = null)
//     {
//         parent::__construct($request);

//         $this->filters = new Filters(
//             (array) $request->query->get('filter', []), [
//                 'meetingDateTime' => 'string',
//                 'partner' => 'string',
//                 'ofwca' => 'string',
//                 'partnerOutsideStructure' => 'string',
//                 'username' => false,
//                 'tookPlace' => 'int',
//                 'typeOfMeeting' => 'int',
//                 'regional' => false,
//             ]
//         );

//         $this->disableCount = $request->query->getBoolean('disableCount', false);
//         $this->sortBy = $request->query->get('sortBy');
//         $this->sortOrder = $request->query->get('sortOrder');
//     }

//     public function getFilters(): Filters
//     {
//         return $this->filters;
//     }

//     public function isDisableCount(): bool
//     {
//         return $this->disableCount;
//     }

//     public function getProfile(): ?Profile
//     {
//         return $this->profile;
//     }

//     public function getSortBy(): ?string
//     {
//         return $this->sortBy;
//     }

//     public function getSortOrder(): ?string
//     {
//         return $this->sortOrder;
//     }

//     public function getUserPermissions(): array
//     {
//         return $this->profile?->getPermissions();
//     }
}
