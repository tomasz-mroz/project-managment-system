<?php


namespace App\Infrastructure\Api\EmailLabs;


use App\Infrastructure\Exception\EmailLabsApiException;
use Exception;
use Psr\Log\LoggerInterface;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Contracts\HttpClient\HttpClientInterface;

class EmailLabsClient
{

    public function __construct(
        private string $smslabsAppKey,
        private string $smslabsAppSecret,
        private HttpClientInterface $httpClient,
        private LoggerInterface $logger,
        private \Swift_Mailer $mailer,
    )
    {
    }

    public function sendMail(string $addToMail, string $subject, string $body): void
    {
        $message = new \Swift_Message();

        $message->setFrom('system@system.pl');
        $message->addTo($addToMail);
        $message->setSubject($subject);


        $message->setBody($body);

        $this->mailer->send($message);
    }
}
