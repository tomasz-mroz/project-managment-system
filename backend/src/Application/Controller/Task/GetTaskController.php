<?php

namespace App\Application\Controller\Task;

use App\Application\Response\Factory\ObjectResponseFactory;
use App\Application\Security\Security;
use App\Application\Security\Voter\Permissions;
use App\Domain\Entity\Task;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\Routing\Annotation\Route;


#[Route(path: '/task/{taskId}', methods: ['GET'])]
#[Security(module: Security::MODULE_TASK, permission: Security::READ)]
class GetTaskController extends AbstractController
{

    public function __construct(
        private ObjectResponseFactory $objectResponseFactory,
    )
    {
    }

    public function __invoke(Task $task): JsonResponse
    {
        $this->denyAccessUnlessGranted(Permissions::READ, $task);

        return $this->objectResponseFactory->create($task);
    }
}