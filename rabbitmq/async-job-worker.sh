#!/bin/bash
set -e

/rabbitmq/rabbitmq-cli-consumer -c /rabbitmq/cli.conf --verbose --url amqp://rabbitmq:rabbitmq@rabbitmq --queue-name async_job --pipe --output -e "/apps/crm/bin/console app:rabbitmq_worker:run_job" &
pid_1=$!
/rabbitmq/rabbitmq-cli-consumer -c /rabbitmq/cli.conf --verbose --url amqp://rabbitmq:rabbitmq@rabbitmq --queue-name async_job --pipe --output -e "/apps/crm/bin/console app:rabbitmq_worker:run_job" &
pid_2=$!
/rabbitmq/rabbitmq-cli-consumer -c /rabbitmq/cli.conf --verbose --url amqp://rabbitmq:rabbitmq@rabbitmq --queue-name async_job --pipe --output -e "/apps/crm/bin/console app:rabbitmq_worker:run_job" &

if  wait $pid_1 && wait $pid_2 && wait $pid_3
then
    echo -e "Processes termination normally"
else
    echo 'One of child failed'
    exit 1
fi
