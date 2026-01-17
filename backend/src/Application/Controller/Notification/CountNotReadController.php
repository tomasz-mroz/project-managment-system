<?php


namespace App\Application\Controller\Notification;


// use App\Application\Common\ControllerHelper;
// use App\Application\Cqrs\Query\Notification\CountNotRead;
// use App\Application\Cqrs\QueryParams\Notification\CountNotReadParams;
// use App\Application\Response\Factory\ObjectResponseFactory;
// use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
// use Symfony\Component\Routing\Annotation\Route;

// #[Route(path: '/notification/method/commonData', methods: ['GET'])]
class CountNotReadController extends AbstractController
{

    // public function __construct(
    //     private CountNotRead $query,
    //     private ControllerHelper $controllerHelper,
    //     private ObjectResponseFactory $objectResponseFactory,
    // )
    // {
    // }

    // public function __invoke()
    // {
    //     $params = new CountNotReadParams(
    //         $this->controllerHelper->getCurrentUserEntity(),
    //     );

    //     return $this->objectResponseFactory->create($this->query->query($params));
    // }
}
