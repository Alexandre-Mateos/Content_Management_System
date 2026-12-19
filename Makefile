php:
	docker compose exec -it php bash

migrate-file:
	docker compose exec -it php php bin/console make:migration

migrate:
	docker compose exec -it php php bin/console doctrine:migrations:migrate
