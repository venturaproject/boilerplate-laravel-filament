ifneq (,$(wildcard .env))
    include .env
    export
endif

APP_CONTAINER = laravel-${PROJECT_NAME}
NODE_CONTAINER = node-${PROJECT_NAME}
SUPERVISOR_CONTAINER = supervisor-${PROJECT_NAME}
MYSQL_CONTAINER = mysql-${PROJECT_NAME}

run:
	@docker compose build --no-cache
	@docker compose up -d

app-container:
	@docker exec -it $(APP_CONTAINER) bash

node-container:
	@docker exec -it $(NODE_CONTAINER) sh

supervisor-container:
	@docker exec -it $(SUPERVISOR_CONTAINER) sh

fix-permissions:
	docker exec -it $(APP_CONTAINER) chown -R www-data:www-data /var/www/storage /var/www/bootstrap/cache
	docker exec -it $(APP_CONTAINER) chmod -R 775 /var/www/storage /var/www/bootstrap/cache

refresh-test-db:
	@echo "Refrescando la base de datos de test (boilerplate_test) con los datos de produccion (${DB_DATABASE})..."
	@docker exec $(MYSQL_CONTAINER) sh -c "MYSQL_PWD='${DB_ROOT_PASSWORD}' mysql -u root -e 'CREATE DATABASE IF NOT EXISTS \`boilerplate_test\`;'"
	@docker exec $(MYSQL_CONTAINER) sh -c "MYSQL_PWD='${DB_ROOT_PASSWORD}' mysqldump -u root ${DB_DATABASE}" | docker exec -i $(MYSQL_CONTAINER) sh -c "MYSQL_PWD='${DB_ROOT_PASSWORD}' mysql -u root boilerplate_test"
	@echo "¡Base de datos de test actualizada!"

test:
	@docker exec $(APP_CONTAINER) php artisan test

# Rector commands
rector-dry-run:
	@docker exec $(APP_CONTAINER) php /var/www/vendor/bin/rector process --dry-run

rector-process:
	@docker exec $(APP_CONTAINER) php /var/www/vendor/bin/rector process

rector-autoload:
	@docker exec $(APP_CONTAINER) php /var/www/vendor/bin/rector process --autoload-file /var/www/vendor/autoload.php

rector-init:
	@docker exec $(APP_CONTAINER) php /var/www/vendor/bin/rector init


	




