<?php

namespace App\Application\CQRS\Query\Job;

use App\Application\CQRS\QueryParams\Job\GetJobFileParams;
use App\Application\CQRS\QueryResult\FileResult;
use App\Infrastructure\Storage\FileStorageInterface;
use Ramsey\Uuid\Uuid;

class GetJobFile
{

    public function __construct(
        private FileStorageInterface $fileStorage,
        private string $tmpDir,
    )
    {
    }

    public function query(GetJobFileParams $params): FileResult
    {
        $filepath = $this->tmpDir . '/job_file_' . Uuid::uuid4()->toString();

        file_put_contents(
            $filepath,
            $this->fileStorage->get($params->getJob()->getFileLocation())
        );

        return new FileResult(
            filepath: $filepath,
            mime: '',
            filename: $params->getJob()->getFileName(),
        );
    }
}
