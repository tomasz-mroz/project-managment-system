<?php

namespace App\Application\Controller\Project;

// use App\Application\Response\Factory\ObjectResponseFactory;
// use App\Application\Security\Security;
// use App\Application\Security\Voter\Permissions;
// use App\Domain\Entity\Project;
// use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
// use Symfony\Component\HttpFoundation\JsonResponse;
// use Symfony\Component\Routing\Annotation\Route;


// #[Route(path: '/project/{projectId}', methods: ['GET'])]
// #[Security(module: Security::MODULE_PROJECT, permission: Security::LIMITED_READ)]
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;

class GetProjectController extends AbstractController
{

//     public function __construct(
//         private ObjectResponseFactory $objectResponseFactory,
//     )
//     {
//     }

//     public function __invoke(Project $project): JsonResponse
//     {
//         $this->denyAccessUnlessGranted(Permissions::READ, $project);

//         return $this->objectResponseFactory->create($project);
//     }
}
