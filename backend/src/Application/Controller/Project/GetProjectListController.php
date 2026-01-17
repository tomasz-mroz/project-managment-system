<?php


namespace App\Application\Controller\Project;

use App\Application\Response\Factory\PaginatedCountedObjectListResponseFactory;
use App\Application\Common\ControllerHelper;
use App\Application\CQRS\Query\Project\GetProjectList;
use App\Application\CQRS\QueryParams\Project\GetProjectListParams;
use App\Application\Response\Factory\ObjectListResponseFactory;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\RequestStack;use Symfony\Component\Routing\Annotation\Route;

class GetProjectListController extends AbstractController
{
     public function __construct(
        private GetProjectList $query,
        private PaginatedCountedObjectListResponseFactory $responseFactory,
        private ObjectListResponseFactory $objectListResponseFactory,
        private RequestStack $requestStack,
        private ControllerHelper $controllerHelper,
     )
     {
     }
    #[Route('/api/project-list', name: 'api_project_list', methods: ['GET'])]

    public function __invoke()
     {
        $params = new GetProjectListParams($this->requestStack->getCurrentRequest(), $this->controllerHelper->getCurrentUserProfile());
        $data = $this->query->query($params);

        if (is_array($data)) {
            return $this->objectListResponseFactory->create($data);
        }

        return $this->responseFactory->create($params, $data, groups: ["Limited"]);
     }
}


