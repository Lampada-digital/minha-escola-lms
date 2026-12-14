#!/usr/bin/env bash
set -euo pipefail
if ! command -v php >/dev/null 2>&1; then echo 'PHP não encontrado. Use um Codespace com PHP 8.3+.'; exit 1; fi
if ! command -v composer >/dev/null 2>&1; then echo 'Composer não encontrado.'; exit 1; fi
php -v
composer install
[ -f .env ] || cp .env.example .env
php artisan key:generate
npm install
printf '\nInstalação das dependências concluída. Configure o banco no .env e execute: php artisan migrate --seed && npm run build && composer run dev\n'
