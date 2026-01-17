<?php


namespace App\Application\CQRS\QueryParams\Notification;


// use App\Application\Cqrs\QueryParams\AbstractPaginatedParams;
// use App\Domain\Entity\User;
// use App\Infrastructure\Doctrine\Filter\Filters;
// use Symfony\Component\HttpFoundation\Request;

class GetNotificationListParams extends AbstractPaginatedParams
{
    // private Filters $filters;

    // private bool $disableCount = false;

    // public function __construct(Request $request, private User $calledBy,)
    // {
    //     parent::__construct($request);

    //     $this->filters = new Filters(
    //         (array) $request->query->get('filter', []), [
    //         ]
    //     );

    //     $this->disableCount = $request->query->getBoolean('disableCount', false);
    // }

    // /**
    //  * @return Filters
    //  */
    // public function getFilters(): Filters
    // {
    //     return $this->filters;
    // }

    // /**
    //  * @return bool
    //  */
    // public function isDisableCount(): bool
    // {
    //     return $this->disableCount;
    // }

    // /**
    //  * @return User
    //  */
    // public function getCalledBy(): User
    // {
    //     return $this->calledBy;
    // }

}
