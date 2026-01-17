<?php

namespace App\Application\Controller\Log;

use App\Application\Common\ControllerHelper;
use App\Application\CQRS\Query\Log\GetLog;
use App\Application\CQRS\QueryParams\Log\GetLogParams;
use App\Application\Response\Factory\PaginatedCountedObjectListResponseFactory;
use App\Application\Security\Security;
use App\Domain\Entity\Project;
use App\Domain\Entity\Log;
// use App\Domain\Entity\Template;
use Symfony\Component\Routing\Annotation\Route;

#[Route(path: '/project/{projectId}/log', methods: ['GET'])]
class GetProjectLogController
{
    public function __construct(
        private GetLog $query,
        private ControllerHelper $controllerHelper,
        private PaginatedCountedObjectListResponseFactory $paginatedCountedObjectListResponseFactory
    )
    {
    }
    public function __invoke(Project $project)
    {
        $params = new GetLogParams(
            $this->controllerHelper->getRequest(),
            Log::ENTITY_PROJECT,
            $project->getUuid()
        );

        return $this->paginatedCountedObjectListResponseFactory->create($params, $this->query->query($params));
    }

}