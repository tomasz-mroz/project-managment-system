<?php


namespace App\Application\Controller\Task;


use App\Application\Common\ControllerHelper;
use App\Application\CQRS\Command\GenerateReport;
use App\Application\CQRS\Query\Task\GetTaskListReport;
use App\Application\CQRS\QueryParams\Task\GetTaskListParams;
use App\Application\Response\UuidResponse;
use App\Application\Security\Security;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\RequestStack;
use Symfony\Component\Messenger\MessageBusInterface;
use Symfony\Component\Routing\Annotation\Route;

#[Route(path: '/task/method/report', methods: ['POST'])]
#[Security(module: Security::MODULE_TASK, permission: Security::READ)]
class GetTaskListReportController extends AbstractController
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
            GetTaskListReport::class,
            GetTaskListParams::class,
            $this->requestStack->getCurrentRequest()->query->all(),
            $this->controllerHelper->getCurrentUserEntity(),
            $this->controllerHelper->getCurrentUserProfile()
        );

        $this->messageBus->dispatch($command);

        return new UuidResponse($command);
    }
}
