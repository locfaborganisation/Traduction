COMPOSE := docker compose
# Les controles de qualite tournent dans l'image de l'API (sans demarrer la base : tests sur SQLite en memoire).
RUN_API := $(COMPOSE) run --rm --no-deps --entrypoint "" -e SKIP_BOOTSTRAP=1
LIMIT ?= 20
VOICE ?= ar-MA-MounaNeural

.DEFAULT_GOAL := help
.PHONY: help up stop logs build migrate import generate-missing test test-unit test-functional test-http phpstan deptrac cs cs-fix quality shell

help: ## Liste les commandes
	@grep -E '^[a-z-]+:.*##' $(MAKEFILE_LIST) | awk 'BEGIN {FS = ":.*## "}; {printf "  \033[36m%-18s\033[0m %s\n", $$1, $$2}'

up: ## Demarre la pile (db, tts, api) ; migrations et import sont lances par l'entrypoint de l'API
	$(COMPOSE) up -d --build --wait

stop: ## Arrete la pile (les volumes sont conserves)
	$(COMPOSE) down

logs: ## Suit les logs
	$(COMPOSE) logs -f --tail=100

build: ## Reconstruit les images
	$(COMPOSE) build

migrate: ## Applique les migrations Doctrine
	$(COMPOSE) exec api php bin/console doctrine:migrations:migrate --no-interaction

import: ## Importe (ou reimporte, sans doublon) le vocabulaire depuis api/data/vocabulary/*.csv
	$(COMPOSE) exec api php bin/console app:vocabulary:import

generate-missing: ## Genere les clips manquants : make generate-missing LIMIT=20 VOICE=ar-MA-MounaNeural
	$(COMPOSE) exec api php bin/console app:audio:generate-missing --limit=$(LIMIT) --voice=$(VOICE)

shell: ## Shell dans le conteneur de l'API
	$(COMPOSE) exec api sh

test: build-api ## PHPUnit : suites unit, functional et http
	$(RUN_API) -e APP_ENV=test api vendor/bin/phpunit

test-unit: build-api
	$(RUN_API) -e APP_ENV=test api vendor/bin/phpunit --testsuite unit

test-functional: build-api
	$(RUN_API) -e APP_ENV=test api vendor/bin/phpunit --testsuite functional

test-http: build-api
	$(RUN_API) -e APP_ENV=test api vendor/bin/phpunit --testsuite http

phpstan: build-api ## PHPStan niveau 9
	$(RUN_API) api sh -c 'APP_ENV=test php bin/console cache:warmup >/dev/null && vendor/bin/phpstan analyse --memory-limit=1G --no-progress'

deptrac: build-api ## Deptrac : couches Domain / Infrastructure / Presentation par contexte
	$(RUN_API) api vendor/bin/deptrac analyse --no-progress

cs: build-api ## PHP-CS-Fixer (verification seule)
	$(RUN_API) api vendor/bin/php-cs-fixer fix --dry-run --diff --allow-risky=yes

cs-fix: build-api ## PHP-CS-Fixer (corrige les fichiers de api/ : necessite le montage des sources)
	$(RUN_API) -v $(CURDIR)/api:/app api vendor/bin/php-cs-fixer fix --allow-risky=yes

quality: cs phpstan deptrac test ## Tous les controles

.PHONY: build-api
build-api:
	@$(COMPOSE) build api
