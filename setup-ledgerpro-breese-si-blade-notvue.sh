#!/bin/bash
set -e

echo "🚀 Instalando Simple ROAS Tracker Fase 1..."

# Instalar Laravel con Sail
curl -s "https://laravel.build/temp" | bash

# Mover y limpiar
mv temp/* .
mv temp/.* . 2>/dev/null || true
rm -rf temp

# Iniciar Sail
./vendor/bin/sail up -d --wait

# Breeze Blade
./vendor/bin/sail composer require laravel/breeze --dev --quiet
./vendor/bin/sail artisan breeze:install blade --dark --no-interaction

# Assets
./vendor/bin/sail npm install --legacy-peer-deps
./vendor/bin/sail npm run dev &

# Final
./vendor/bin/sail artisan key:generate
./vendor/bin/sail artisan migrate:fresh --seed --force
./vendor/bin/sail artisan storage:link
./vendor/bin/sail composer require maatwebsite/excel --quiet

echo "✅ Instalado! URL: http://localhost"
echo "Login: http://localhost/login"
