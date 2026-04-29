#!/bin/bash

SCRIPT_DIR="$(dirname "$0")/Docker"

cd "$SCRIPT_DIR"

USAGE="Usage: $0 [--start-docker] [--composer-update] [--create-tenant <username> <password>] [--simulate [id] [count]]"

if [ $# -eq 0 ]; then
    echo "$USAGE"
    exit 0
fi

while [ $# -gt 0 ]; do
    case "$1" in
        --start-docker)
            docker compose up -d
            shift
            ;;
        --composer-update)
            docker compose exec php composer update
            shift
            ;;
        --create-tenant)
            if [ -z "$2" ] || [ -z "$3" ]; then
                echo "Usage: --create-tenant <username> <password>"
                exit 1
            fi
            docker compose exec php php /var/www/html/console.php --create-tenant "$2" "$3"
            shift 3
            ;;
        --simulate)
            docker compose exec php php /var/www/html/console.php --simulate "$2" "$3"
            shift 3
            ;;
        *)
            echo "Unknown argument: $1"
            echo "$USAGE"
            shift
            ;;
    esac
done
