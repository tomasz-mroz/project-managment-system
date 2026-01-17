<?php


namespace App\Application\Controller\Project;


use App\Application\Common\ControllerHelper;
use App\Application\CQRS\Command\GenerateReport;
use App\Application\CQRS\Query\Project\GetProjectListReport;
use App\Application\CQRS\QueryParams\Project\GetProjectListParams;
use App\Application\Response\UuidResponse;
use App\Application\Security\Security;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\RequestStack;
use Symfony\Component\Messenger\MessageBusInterface;
use Symfony\Component\Routing\Annotation\Route;

#[Route(path: '/project/method/report', methods: ['POST'])]
#[Security(module: Security::MODULE_PROJECT, permission: Security::READ)]
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;

class GetProjectListReportController extends AbstractController
{
    public function __construct(
        private RequestStack $requestStack,
        private ControllerHelper $controllerHelper,
        private MessageBusInterface $messageBus,
    )
    {
    }

    public function __invoke()
    {
        $command = new GenerateReport(
            GetProjectListReport::class,
            GetProjectListParams::class,
            $this->requestStack->getCurrentRequest()->query->all(),
            $this->controllerHelper->getCurrentUserEntity(),
            $this->controllerHelper->getCurrentUserProfile()
        );

        $this->messageBus->dispatch($command);

        return new UuidResponse($command);
    }
}
