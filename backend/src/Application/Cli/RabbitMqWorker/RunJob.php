<?php

namespace App\Application\Cli\RabbitMqWorker;

use App\Application\Service\AsyncJobService;
use Symfony\Component\Console\Command\Command;
use Symfony\Component\Console\Input\InputInterface;
use Symfony\Component\Console\Output\OutputInterface;

class RunJob extends Command
{
    public static $defaultName = 'app:rabbitmq_worker:run_job';

    public function __construct(
        private AsyncJobService $asyncJobService,
    )
    {
        parent::__construct();
    }

    public function execute(InputInterface $input, OutputInterface $output)
    {
        $metadata = file_get_contents("php://fd/3");
        if (false === $metadata) {
            fwrite(STDERR, "failed to read metadata from fd3\n");
            exit(1);
        }

        $metadata = json_decode($metadata, true);
        if (JSON_ERROR_NONE != json_last_error()) {
            fwrite(STDERR, "failed to decode metadata\n");
            fwrite(STDERR, json_last_error_msg() . PHP_EOL);
            exit(1);
        }

        $body = file_get_contents("php://stdin");
        if (false === $body) {
            fwrite(STDERR, "failed to read body from STDIN\n");
            exit(1);
        }

        $bodyArray = json_decode($body, true);
        $this->asyncJobService->runJob($bodyArray);

        return 0;
    }
}
