#!/usr/bin/env bash
# Corre en el servidor de Hostinger; lo llama GitHub Actions por SSH.
# Uso: ./deploy.sh [rama]   (por omisión master)
# No toca .env, database/database.sqlite ni vendor: están fuera de git.
set -euo pipefail
# En Hostinger el "php" de la terminal es 7.4 aunque hPanel diga 8.3; esto fuerza 8.3 (también para composer).
export PATH="/opt/alt/php83/usr/bin:$PATH"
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
