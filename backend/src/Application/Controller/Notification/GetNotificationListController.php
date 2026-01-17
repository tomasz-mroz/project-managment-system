<?php


namespace App\Application\Controller\Notification;


// use App\Application\Common\ControllerHelper;
// use App\Application\Cqrs\Query\Notification\GetNotificationList;
// use App\Application\Cqrs\QueryParams\Notification\GetNotificationListParams;
// use App\Application\Response\Factory\ObjectListResponseFactory;
// use App\Application\Response\Factory\PaginatedCountedObjectListResponseFactory;
// use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
// use Symfony\Component\HttpFoundation\RequestStack;
// use Symfony\Component\Routing\Annotation\Route;

// #[Route(path: '/notification', methods: ['GET'])]
class GetNotificationListController extends AbstractController
{

    // public function __construct(
    //     private GetNotificationList $query,
    //     private PaginatedCountedObjectListResponseFactory $responseFactory,
    //     private ObjectListResponseFactory $objectListResponseFactory,
    //     private RequestStack $requestStack,
    //     private ControllerHelper $controllerHelper,
    // )
    // {
    // }

    // public function __invoke()
    // {
    //     $params = new GetNotificationListParams(
    //         $this->requestStack->getCurrentRequest(),
    //         $this->controllerHelper->getCurrentUserEntity(),
    //     );

    //     $data = $this->query->query($params);

    //     if (is_array($data)) {
    //         return $this->objectListResponseFactory->create($data);
    //     }

    //     return $this->responseFactory->create($params, $data);
    // }
}
