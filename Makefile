dc = docker compose

up:
	$(dc) up -d

down:
	$(dc) down

build:
	$(dc) build --no-cache

bash:
	$(dc) exec php sh

console:
	$(dc) exec php php bin/console $(cmd)

composer:
	$(dc) exec php composer $(cmd)

db-create:
	$(dc) exec php php bin/console doctrine:database:create --if-not-exists

migrate:
	$(dc) exec php php bin/console doctrine:migrations:migrate --no-interaction

fixtures:
	$(dc) exec php php bin/console doctrine:fixtures:load --no-interaction

cache-clear:
	$(dc) exec php php bin/console cache:clear

logs:
	$(dc) logs -f
