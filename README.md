## PHP Symfony Application

### Initializing project for local development

```shell
# Copy Docker override file and fill up values based on your local environment (UID & GID of current user)
cp docker-compose.override.yml.dist docker-compose.override.yml
nano docker-compose.override.yml

# Create .env.local file
cp src/.env src/.env.local

# Create empty directories for symfony application dependencies and caches
mkdir vendor
mkdir var
```

### Building Docker images

> Run those commands in project root directory

```shell
docker build -f docker/php/Dockerfile -t symfony-nbp-phpfpm:latest .
docker build -f docker/nginx/Dockerfile -t symfony-nbp-nginx:latest .
docker build -f docker/postgresql/Dockerfile -t symfony-nbp-postgresql:latest .
docker build -f docker/redis/Dockerfile -t symfony-nbp-redis:latest .
```

### Install & build frontend dependencies

> Run those commands in project root directory

Installing packages:

```shell
docker run --rm \
  -e HOME=/app/var/node \
  -v "$PWD:/app" \
  -u "$UID:$GID" \
  -w /app/src \
  node:23.9-bullseye \
  yarn install
```

Building assets:

```shell
docker run --rm \
  -e HOME=/app/var/node \
  -v "$PWD:/app" \
  -u "$UID:$GID" \
  -w /app/src \
  node:23.9-bullseye \
  yarn dev
```

## Stack Docker compose stack

```shell
docker compose up -d
```

## Install composer dependencies

```shell
docker exec -it symfony-nbp-app composer install
```

## Create database tables and preload them with default data

```shell
docker exec -it symfony-nbp-app bin/console doctrine:migrations:migrate
docker exec -it symfony-nbp-app bin/console doctrine:fixtures:load
```

## Run unit tests

```shell
# Create phpunit.xml file
cp src/phpunit.xml.dist src/phpunit.xml

docker exec -it symfony-nbp-app bin/console doctrine:database:drop --env=test --if-exists --quiet --force;
docker exec -it symfony-nbp-app bin/console doctrine:database:create --env=test;
docker exec symfony-nbp-app bin/console doctrine:migrations:migrate --env=test;
docker exec symfony-nbp-app bin/console doctrine:fixtures:load -n --env=test;
```

```shell
docker exec -it symfony-nbp-app bin/phpunit;
```