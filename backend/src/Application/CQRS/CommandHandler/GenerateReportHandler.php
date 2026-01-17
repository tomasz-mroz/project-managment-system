<?php

namespace App\Application\Cqrs\CommandHandler;

use App\Application\Cqrs\Command\GenerateReport;
use App\Application\Cqrs\Command\GenerateReportAsync;
use App\Application\Cqrs\CommandHandlerInterface;
use App\Application\Serializer\SerializerContextCreator;
use App\Application\Service\AsyncJobService;
use JMS\Serializer\SerializerInterface;

class GenerateReportHandler implements CommandHandlerInterface
{

    public function __construct(
        private AsyncJobService $asyncJobService,
        private SerializerInterface $serializer,
        private SerializerContextCreator $serializerContextCreator,
    )
    {
    }

    public function __invoke(GenerateReport $command)
    {
        $this->asyncJobService->queueJob(
            GenerateReportAsync::class,
            [
                'queryClass' => $command->getQueryClass(),
                'paramsClass' => $command->getParamsClass(),
                'queryParameters' => $command->getQueryParameters(),
                'profile' => json_decode(
                    $this->serializer->serialize($command->getCalledByProfile(), 'json', $this->serializerContextCreator->create()),
                    true
                )
            ],
            $command->getCalledByUser(),
            $command->getUuid(),
        );
    }
}
