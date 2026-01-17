<?php


namespace App\Application\Controller\Notification;


// use App\Application\Cqrs\Query\Notification\DownloadNotificationFile;
// use App\Application\Cqrs\QueryParams\Notification\DownloadNotificationFileParams;
// use App\Application\Response\Factory\FileResponseFactory;
// use App\Domain\Entity\Notification;
// use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
// use Symfony\Component\Routing\Annotation\Route;

// #[Route(path: '/notification/{notificationId}/downloadFile', methods: ['GET'])]
class DownloadNotificationFileController extends AbstractController
{
    // public function __construct(
    //     private DownloadNotificationFile $query,
    //     private FileResponseFactory $fileResponseFactory,
    // )
    // {
    // }

    // public function __invoke(Notification $notification)
    // {
    //     $params = new DownloadNotificationFileParams($notification);

    //     return $this->fileResponseFactory->create($this->query->query($params));
    // }
}
