# OS Countdown App Makefile
# A simple countdown application for events and appointments

.PHONY: help build up down restart logs shell test test-unit test-integration test-feature test-coverage test-html clean install composer-install composer-update composer-dump-autoload lint format

# Default target
help:
	@echo "OS Countdown App - Available Commands:"
	@echo ""
	@echo "Docker Commands:"
	@echo "  build          - Build Docker images"
	@echo "  up             - Start the application"
	@echo "  down           - Stop the application"
	@echo "  restart        - Restart the application"
	@echo "  logs           - Show application logs"
	@echo "  shell          - Open shell in app container"
	@echo ""
	@echo "Testing:"
	@echo "  test           - Run all tests with coverage"
	@echo "  test-unit      - Run unit tests only"
	@echo "  test-integration - Run integration tests only"
	@echo "  test-feature   - Run feature tests only"
	@echo "  test-coverage  - Run tests with text coverage report"
	@echo "  test-html      - Run tests with HTML coverage report"
	@echo ""
	@echo "Development:"
	@echo "  install        - Install dependencies"
	@echo "  composer-install - Install Composer dependencies"
	@echo "  composer-update - Update Composer dependencies"
	@echo "  composer-dump-autoload - Regenerate autoloader"
	@echo ""
	@echo "Maintenance:"
	@echo "  clean          - Clean up generated files"
	@echo "  logs           - Show application logs"

# Docker Commands
build:
	docker compose -f docker/docker-compose.yml build

up:
	docker compose -f docker/docker-compose.yml up -d

down:
	docker compose -f docker/docker-compose.yml down

restart: down up

logs:
	docker compose -f docker/docker-compose.yml logs -f

shell:
	docker compose -f docker/docker-compose.yml exec app bash

# Testing Commands
test:
	docker compose -f docker/docker-compose.yml exec app vendor/bin/phpunit --coverage-text

test-unit:
	docker compose -f docker/docker-compose.yml exec app vendor/bin/phpunit tests/Unit

test-integration:
	docker compose -f docker/docker-compose.yml exec app vendor/bin/phpunit tests/Integration

test-feature:
	docker compose -f docker/docker-compose.yml exec app vendor/bin/phpunit tests/Feature

test-coverage:
	docker compose -f docker/docker-compose.yml exec app vendor/bin/phpunit --coverage-text

test-html:
	docker compose -f docker/docker-compose.yml exec app vendor/bin/phpunit --coverage-html coverage

# Development Commands
install: build up composer-install

composer-install:
	docker compose -f docker/docker-compose.yml exec app composer install

composer-update:
	docker compose -f docker/docker-compose.yml exec app composer update

composer-dump-autoload:
	docker compose -f docker/docker-compose.yml exec app composer dump-autoload

# Maintenance Commands
clean:
	rm -rf coverage/
	rm -rf .phpunit.cache/
	rm -rf data/countdowns.json
	find . -name "*.log" -delete
	find . -name ".DS_Store" -delete

# Quick development workflow
dev: install test
	@echo "Development environment ready!"
	@echo "Application running at: http://localhost"
	@echo "Run 'make shell' to access the container"
	@echo "Run 'make test' to run tests"

# Production-like setup
prod: build up composer-install
	@echo "Production-like environment ready!"
	@echo "Application running at: http://localhost"

# Show application status
status:
	@echo "Docker containers:"
	docker compose -f docker/docker-compose.yml ps
	@echo ""
	@echo "Test coverage:"
	docker compose -f docker/docker-compose.yml exec app vendor/bin/phpunit --coverage-text 2>/dev/null || echo "Run 'make test' to see coverage"
