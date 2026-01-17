PREFIX="project-managment-system"
USER='default'

run:
	@docker-compose -p $(PREFIX) up -d --force-recreate


build-php-fpm:
	@docker-compose -f compose.yml -p $(PREFIX) build php-fpm-81
	@docker-compose -f compose.yml -p $(PREFIX) build php-fpm-async-job-worker

restart:
	@docker-compose -f compose.yml -p $(PREFIX) up -d --force-recreate --no-deps --scale php-fpm-async-job-worker=$(WORKERS) php-fpm-async-job-worker
