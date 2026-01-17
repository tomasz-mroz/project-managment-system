<?php


namespace App\Application\Controller\Job;


use App\Application\Common\ControllerHelper;
use App\Application\Response\Factory\ObjectResponseFactory;
use App\Domain\Entity\Job;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpKernel\Exception\AccessDeniedHttpException;
use Symfony\Component\Routing\Annotation\Route;

#[Route(path: '/job/{jobId}', methods: ['GET'])]
class GetJobController extends AbstractController
{
    public function __construct(
        private ObjectResponseFactory $objectResponseFactory,
        private ControllerHelper $controllerHelper,
    )
    {
    }

    public function __invoke(Job $job): JsonResponse
    {
        if ($job->getCalledBy()?->getUuid() !== $this->controllerHelper->getCurrentUserEntity()->getUuid()) {
            throw new AccessDeniedHttpException();
        }

        return $this->objectResponseFactory->create($job);
    }
}
