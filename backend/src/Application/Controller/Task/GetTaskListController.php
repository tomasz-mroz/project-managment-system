<?php


namespace App\Application\Controller\Task;

use App\Application\Common\ControllerHelper;
use App\Application\CQRS\Query\Task\GetTaskList;
use App\Application\CQRS\QueryParams\Task\GetTaskListParams;
use App\Application\Response\Factory\ObjectListResponseFactory;
use App\Application\Response\Factory\PaginatedCountedObjectListResponseFactory;
use App\Application\Security\Security;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\RequestStack;
use Symfony\Component\Routing\Annotation\Route;

#[Route(path: '/task', methods: ['GET'])]
#[Security(module: Security::MODULE_TASK, permission: Security::READ)]
class GetTaskListController extends AbstractController
{
    public function __construct(
        private GetTaskList $query,
        private PaginatedCountedObjectListResponseFactory $responseFactory,
        private ObjectListResponseFactory $objectListResponseFactory,
        private RequestStack $requestStack,
        private ControllerHelper $controllerHelper,
    )
    {
    }

    public function __invoke()
    {
        $params = new GetTaskListParams($this->requestStack->getCurrentRequest(), $this->controllerHelper->getCurrentUserProfile());
        $data = $this->query->query($params);

        if (is_array($data)) {
            return $this->objectListResponseFactory->create($data);
        }

        return $this->responseFactory->create($params, $data, groups: ["Limited"]);    }
}


