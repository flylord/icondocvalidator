# Docker Environment

## Services

| Service    | URL / Port              | Notes                          |
| ---------- | ----------------------- | ------------------------------ |
| PHP + Apache | http://localhost:8070 | PHP 8.1, Composer              |
| MySQL      | localhost:3070          | MySQL 8                        |
| PHPMyAdmin | http://localhost:8071   | Always starts with other services |

## Commands

```bash
# Start all services (php + mysql + phpmyadmin)
docker compose up -d

# Stop
docker compose down

# Shell into PHP container
docker compose exec php bash

# Run Composer inside container
docker compose exec php composer install

# View logs
docker compose logs -f

# Seed sample tenants and rules via simulation
docker compose exec php php /var/www/html/console.php --simulate

# Run validation simulation (existing tenant by ID, 20 docs)
docker compose exec php php /var/www/html/console.php --simulate 1 20
```

## Database Credentials

Configured in `.env`:

| Variable         | Default          |
| ---------------- | ---------------- |
| DB_NAME          | iconplc_db       |
| DB_USER          | iconplc_user     |
| DB_PASSWORD      | iconplc_password |
| DB_ROOT_PASSWORD | root_password    |
