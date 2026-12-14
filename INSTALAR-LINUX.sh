#!/usr/bin/env bash
# Instala a NovaLens Store numa pasta irmã "novalens-laravel".
# Por omissão usa MySQL. Variáveis opcionais:
#   BASE_DADOS=sqlite ./INSTALAR-LINUX.sh
#   DB_HOST=127.0.0.1 DB_PORT=3306 DB_NAME=novalens DB_USER=root DB_PASSWORD=segredo ./INSTALAR-LINUX.sh
set -euo pipefail
ORIGIN="$(cd "$(dirname "$0")" && pwd)"
TARGET="$(dirname "$ORIGIN")/novalens-laravel"
BASE_DADOS="${BASE_DADOS:-mysql}"
command -v composer >/dev/null || { echo "Instala PHP e Composer primeiro."; exit 1; }
test ! -e "$TARGET" || { echo "Pasta novalens-laravel já existe."; exit 1; }
composer create-project laravel/laravel "$TARGET" '^12.0'
cp -R "$ORIGIN"/app "$ORIGIN"/bootstrap "$ORIGIN"/database "$ORIGIN"/resources "$ORIGIN"/routes "$ORIGIN"/tests "$ORIGIN"/public "$TARGET"/
cp "$ORIGIN"/README.md "$TARGET"/README.md
cd "$TARGET"
test -f .env || cp .env.example .env
php artisan key:generate
if [ "$BASE_DADOS" = "mysql" ]; then
  php database/mysql/configurar-mysql.php --host="${DB_HOST:-127.0.0.1}" --port="${DB_PORT:-3306}" \
    --database="${DB_NAME:-novalens}" --user="${DB_USER:-root}" --password="${DB_PASSWORD:-}"
else
  touch database/database.sqlite
fi
php artisan config:clear
php artisan migrate --seed --force
echo "Executa: cd '$TARGET' && php artisan serve"
