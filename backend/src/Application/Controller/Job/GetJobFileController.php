<?php


namespace App\Application\Controller\Job;


use App\Application\Common\ControllerHelper;
use App\Application\CQRS\Query\Job\GetJobFile;
use App\Application\CQRS\QueryParams\Job\GetJobFileParams;
use App\Application\Response\Factory\FileResponseFactory;
use App\Application\Security\Security;
use App\Application\Security\Voter\Permissions;
use App\Domain\Entity\Document;
use App\Domain\Entity\Job;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpKernel\Exception\AccessDeniedHttpException;
use Symfony\Component\Routing\Annotation\Route;

#[Route(path: '/job/{jobId}/downloadFile', methods: ['GET'])]
class GetJobFileController extends AbstractController
{
    public function __construct(
        private GetJobFile $query,
        private FileResponseFactory $fileResponseFactory,
        private ControllerHelper $controllerHelper,
    )
    {
    }

    public function __invoke(Job $job)
    {
        ini_set('memory_limit', '2048M');
        if ($job->getCalledBy()?->getUuid() !== $this->controllerHelper->getCurrentUserEntity()->getUuid()) {
            throw new AccessDeniedHttpException();
        }

        $params = new GetJobFileParams($job);

        return $this->fileResponseFactory->create($this->query->query($params));
    }
}
