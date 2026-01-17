<?php

namespace App\Application\Cqrs\CommandHandler;

use App\Application\Cqrs\Command\GenerateReportAsync;
use App\Application\Cqrs\CommandHandlerInterface;
use App\Application\Cqrs\QueryResult\FileResult;
use App\Domain\PersistenceInterface;
use App\Domain\Repository\JobRepositoryInterface;
use App\Infrastructure\Storage\FileStorageInterface;
use Symfony\Component\DependencyInjection\ContainerInterface;
use Symfony\Component\HttpFoundation\Request;

class GenerateReportAsyncHandler implements CommandHandlerInterface
{

    public function __construct(
        private ContainerInterface $container,
        private PersistenceInterface $persistence,
        private FileStorageInterface $fileStorage,
        private JobRepositoryInterface $jobRepository,
    )
    {
    }

    public function __invoke(GenerateReportAsync $command)
    {
        $query = $this->container->get($command->getQueryClass());

        $params = new ($command->getParamsClass())(
            new Request($command->getQueryParameters()), $command?->getProfile()
        );

        /** @var FileResult $reportResult */
        $reportResult = $query->query($params);

        $job = $this->jobRepository->find($command->getJob()->getUuid());

        $job->setFileLocation('/job/' . basename($reportResult->getFilepath()));
        $job->setFileName($reportResult->getFilename());
        $job->setSuccess(true);
        $job->setProgress(100);
        $job->setExitCode(200);
        $this->fileStorage->addLargeFile(
            '/job/',
            $reportResult->getFilepath()
        );

        $this->persistence->flush();
    }
}
