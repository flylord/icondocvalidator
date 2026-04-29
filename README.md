# Document Validation Platform

Multi-tenant document validation platform built in PHP 8.1+.

## Design Reasoning

The system uses the Strategy pattern for validation rules. Each rule implements `ValidationRuleInterface`, so adding a new one is just a matter of creating a class in `src/Rules/`. `RuleManager` and `ClassFinder` pick it up automatically at runtime.

The validation flow works like this: `TenantRuleResolver` loads the tenant's rules from the database and builds rule instances from their JSON config. `DocumentValidator` then runs all of them against the document, collecting every error (it doesn't stop at the first failure). `ValidationResult` merges everything into a single pass/fail with the full error list.

Database access goes through repository classes with prepared statements, so there's no SQL in services or controllers. `Document`, `ValidationResult`, and `Tenant` are value objects with readonly properties. Rules check their own config in the constructor and throw `InvalidRuleConfigException` if something's wrong, so bad config never makes it to validation time.

## Some Decision Explanations

`ClassFinder` and `Container` are classes I already use in other projects. I also use the model/repository/controller pattern a lot across projects. Because of this, I reused existing code rather than writing everything from scratch. So the codebase goes a bit beyond "only write enough code to exercise the underlying object model" - but the extra structure comes from proven, reusable components I already had on hand.


## Integration Script

`demo.php` shows the core object model working without any database or Docker. It creates rules, validates a few documents (both passing and failing), and demonstrates what happens with bad rule config.

```bash
# From inside the PHP container
docker compose -f Docker/docker-compose.yml exec php php /var/www/html/demo.php
```

## Quick Start

```bash
# Start containers + install deps + create a tenant
./manager.sh --start-docker --composer-update --create-tenant myuser mypass
```

### manager.sh flags

| Flag                | What it does                                           |
| ------------------- | ------------------------------------------------------ |
| `--start-docker`    | Starts Docker containers (`docker compose up -d`)      |
| `--composer-update` | Runs `composer update` inside the PHP container         |
| `--create-tenant <username> <password>` | Creates a tenant with given credentials |
| `--simulate [tenant_id] [count]` | Validates random docs for a tenant (creates new tenant if no ID given, default 10 docs) |

The `--simulate` command picks random documents from `documents/test-documents.json` (50 varied test documents covering edge cases like empty content, prohibited words, missing metadata, unicode, XSS payloads, and boundary lengths).

Examples:
```bash
./manager.sh --simulate              # new tenant, 10 docs
./manager.sh --simulate 1            # existing tenant ID 1, 10 docs
./manager.sh --simulate 1 25         # existing tenant ID 1, 25 docs
```

Flags can be combined: `./manager.sh --start-docker --composer-update --create-tenant myuser mypass`

## URLs

| Service      | URL                          |
| ------------ | ---------------------------- |
| Application  | http://localhost:8070        |
| PHPMyAdmin   | http://localhost:8071        |

Login with the tenant credentials you created.

## Testing

Tests use [Pest v1](https://pestphp.com/) and run inside the PHP container.

```bash
docker compose -f Docker/docker-compose.yml exec php vendor/bin/pest
```

## Docker

The app runs on Docker Compose (PHP/Apache, MySQL, phpMyAdmin).

See [Docker/README.md](Docker/README.md) for service details, commands, and database credentials.
