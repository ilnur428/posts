.PHONY: up down build seed test css

up:
	docker compose up -d

down:
	docker compose down

build:
	docker compose build --no-cache

seed:
	docker compose exec app php db/seed.php

test:
	docker compose exec app ./vendor/bin/phpunit

css:
	npx sass assets/scss/main.scss public/css/main.css --style=compressed

css-watch:
	npx sass --watch assets/scss/main.scss public/css/main.css
