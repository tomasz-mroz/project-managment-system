<?php


namespace App\Application\Controller\Documentation;

use App\Application\Common\ControllerHelper;
use App\Application\CQRS\Query\Documentation\GetDocumentationList;
use App\Application\CQRS\QueryParams\Documentation\GetDocumentationListParams;
use App\Application\Response\Factory\ObjectListResponseFactory;
use App\Application\Response\Factory\PaginatedCountedObjectListResponseFactory;
use App\Application\Security\Security;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\RequestStack;
use Symfony\Component\Routing\Annotation\Route;

#[Route(path: '/documentation', methods: ['GET'])]
#[Security(module: Security::MODULE_DOCUMENTATION, permission: Security::LIMITED_READ)]
class GetDocumentationListController extends AbstractController
{
    public function __construct(
        private GetDocumentationList $query,
        private PaginatedCountedObjectListResponseFactory $responseFactory,
        private ObjectListResponseFactory $objectListResponseFactory,
        private RequestStack $requestStack,
        private ControllerHelper $controllerHelper,
    )
    {
    }

    public function __invoke()
    {
        $params = new GetDocumentationListParams($this->requestStack->getCurrentRequest(), $this->controllerHelper->getCurrentUserProfile());
        $data = $this->query->query($params);

        if (is_array($data)) {
            return $this->objectListResponseFactory->create($data);
        }

        return $this->responseFactory->create($params, $data, groups: ["Limited"]);    }
}


