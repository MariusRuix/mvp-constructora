#!/usr/bin/env bash
# Corre en el servidor de Hostinger; lo llama GitHub Actions por SSH.
# Uso: ./deploy.sh [rama]   (por omisión master)
# No toca .env, database/database.sqlite, vendor ni public/build: están fuera de git.
set -euo pipefail
cd "$(dirname "$0")"
RAMA="${1:-master}"

php artisan down --retry=15 || true
trap 'php artisan up' EXIT # el sitio vuelve aunque algo falle a la mitad

git fetch --prune origin
git checkout -q "$RAMA"
git reset --hard -q "origin/$RAMA"

composer install --no-dev --optimize-autoloader --no-interaction --no-progress
php artisan migrate --force
php artisan optimize

echo "Desplegado: $RAMA @ $(git rev-parse --short HEAD)"
