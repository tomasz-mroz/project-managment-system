<?php


namespace App\Application\Controller\User;


// use App\Application\Response\Factory\ObjectListResponseFactory;
// use App\Application\Security\Security;
// use App\Application\Security\Voter\Permissions;
// use App\Domain\Entity\Ofwca;
// use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
// use Symfony\Component\Routing\Annotation\Route;

// #[Route(path: '/ofwca/{ofwcaId}/krk', methods: ['GET'])]
// #[Security(module: Security::MODULE_KRK, permission: Security::READ)]
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;

class GetUserProjectsController extends AbstractController
{

//     public function __construct(
//         private ObjectListResponseFactory $responseFactory,
//     )
//     {
//     }

//     public function __invoke(Ofwca $ofwca)
//     {
//         $this->denyAccessUnlessGranted(Permissions::MANAGE, $ofwca);

//         return $this->responseFactory->create($user->getProjects()->toArray());
//     }

}
