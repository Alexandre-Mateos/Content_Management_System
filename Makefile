php:
	docker compose exec -it php bash

php-logs:
	docker compose logs php -f

node:
	docker compose exec -it node bash

node-logs:
	docker compose logs node -f

migrate-file:
	docker compose exec -it php php bin/console make:migration

migrate:
	docker compose exec -it php php bin/console doctrine:migrations:migrate

clear:
	docker compose exec php php bin/console cache:clear
