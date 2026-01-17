<?php


namespace App\Application\Controller\User;


// use App\Application\Response\Factory\ObjectListResponseFactory;
// use App\Application\Security\Security;
// use App\Application\Security\Voter\Permissions;
// use App\Domain\Entity\User;
// use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
// use Symfony\Component\Routing\Annotation\Route;

// #[Route(path: '/user/{userId}/tasks', methods: ['GET'])]
// #[Security(module: Security::MODULE_USER, permission: Security::READ)]
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;

class GetUserTaskListController extends AbstractController
{

//     public function __construct(
//         private ObjectListResponseFactory $responseFactory,
//     )
//     {
//     }

//     public function __invoke(User $user)
//     {
//         $this->denyAccessUnlessGranted(Permissions::MANAGE, $user);
//         return $this->responseFactory->create($user->getTasks()->toArray());
//     }

}
