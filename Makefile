include .env

PHP_BINARY := php
ARTISAN := artisan
ARTISAN_BINARY := ${PHP_BINARY} ${ARTISAN}

.DEFAULT_GOAL := dockerized
.PHONY: dockerized shell docker/up docker/down docker/ps docker/build supervisor/start supervisor/stop supervisor/status composer/install composer/update composer/audit composer/cs migrate migrate/rollback migrate/refresh optimize optimize/clear key/generate storage/link application/install application/refresh install update refresh up down ps cs

define do_exec
	@docker-compose exec --no-TTY --user="${APPLICATION_RUN_USER}:${APPLICATION_RUN_GROUP}" application ${1}
endef

dockerized:
	@echo "Dockerized"

shell: docker-compose.yml
	@docker-compose exec --user="${APPLICATION_RUN_USER}:${APPLICATION_RUN_GROUP}" application bash

docker/up: docker-compose.yml
	@docker-compose up --remove-orphans --detach --wait

docker/down: docker-compose.yml
	@docker-compose down --remove-orphans

docker/ps: docker-compose.yml
	@docker-compose ps

docker/build: docker-compose.yml
	@docker-compose build

supervisor/start:
	@docker-compose exec --no-TTY application supervisorctl --configuration=/etc/supervisor/application.conf start all

supervisor/stop:
	@docker-compose exec --no-TTY application supervisorctl --configuration=/etc/supervisor/application.conf stop all

supervisor/status:
	@docker-compose exec --no-TTY application supervisorctl --configuration=/etc/supervisor/application.conf status

composer/install: html/composer.json
	$(call do_exec, composer install)

composer/update: html/composer.lock
	$(call do_exec, composer update)

composer/audit: html/composer.json
	$(call do_exec, composer audit) || exit 0

composer/cs: html/composer.json
	$(call do_exec, composer cs)

migrate: html/artisan
	$(call do_exec, ${ARTISAN_BINARY} migrate --seed)

migrate/rollback: html/artisan
	$(call do_exec, ${ARTISAN_BINARY} migrate:rollback)

migrate/refresh: html/artisan
	$(call do_exec, ${ARTISAN_BINARY} migrate:refresh --seed)

optimize: html/artisan
	$(call do_exec, ${ARTISAN_BINARY} optimize)

optimize/clear: html/artisan
	$(call do_exec, ${ARTISAN_BINARY} optimize:clear)

key/generate: html/artisan
	$(call do_exec, ${ARTISAN_BINARY} key:generate)

storage/link: html/artisan
	$(call do_exec, ${ARTISAN_BINARY} storage:link)

application/install: migrate optimize/clear storage/link

application/refresh: migrate/refresh optimize/clear storage/link

install: composer/install composer/audit key/generate application/install

update: composer/update composer/audit application/install

refresh: composer/install composer/audit application/refresh

up: docker/build docker/up

down: docker/down

ps: docker/ps

cs: composer/cs
