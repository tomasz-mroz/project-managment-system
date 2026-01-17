<?php

namespace App\Application\Controller\Documentation;

use App\Application\Response\Factory\ObjectResponseFactory;
use App\Application\Security\Security;
use App\Application\Security\Voter\Permissions;
use App\Domain\Entity\Documentation;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\Routing\Annotation\Route;


#[Route(path: '/documentation/{documentationId}', methods: ['GET'])]
#[Security(module: Security::MODULE_DOCUMENTATION, permission: Security::LIMITED_READ)]
class GetDocumentationController extends AbstractController
{

    public function __construct(
        private ObjectResponseFactory $objectResponseFactory,
    )
    {
    }

    public function __invoke(Documentation $documentation): JsonResponse
    {
        $this->denyAccessUnlessGranted(Permissions::READ, $documentation);

        return $this->objectResponseFactory->create($documentation);
    }
}