#!/usr/bin/env bash
set -e

cd /app

# .env desde .env.example si no existe
if [ ! -f .env ]; then
    echo "[entrypoint] copiando .env.example -> .env"
    cp .env.example .env
fi

# Forzar bloque DB en .env con valores de compose.
# Laravel 11 scaffolda .env con DB_CONNECTION=sqlite y comenta el resto, asi que
# lo reemplazamos por completo para que sea consistente con las env vars del compose.
echo "[entrypoint] sincronizando bloque DB de .env con vars de compose"
# Eliminar lineas DB_* (con o sin comentario delante) y appendear las nuevas
sed -i -E '/^#?\s*DB_(CONNECTION|HOST|PORT|DATABASE|USERNAME|PASSWORD)=.*/d' .env
cat >> .env <<EOF
DB_CONNECTION=${DB_CONNECTION}
DB_HOST=${DB_HOST}
DB_PORT=${DB_PORT}
DB_DATABASE=${DB_DATABASE}
DB_USERNAME=${DB_USERNAME}
DB_PASSWORD=${DB_PASSWORD}
EOF

# Vendor: instalar si falta
if [ ! -d vendor ] || [ ! -f vendor/autoload.php ]; then
    echo "[entrypoint] instalando dependencias composer"
    composer install --no-dev --optimize-autoloader --no-interaction --prefer-dist --no-progress
fi

# APP_KEY: generar si esta vacio
if ! grep -qE '^APP_KEY=base64:' .env; then
    echo "[entrypoint] generando APP_KEY"
    php artisan key:generate --force
fi

# routes/api.php: instalar el scaffold de API si no existe
if [ ! -f routes/api.php ]; then
    echo "[entrypoint] instalando scaffold de API (php artisan install:api)"
    php artisan install:api --no-interaction --without-migration-prompt || true
fi

# Esperar a MySQL
echo "[entrypoint] esperando MySQL en ${DB_HOST}:${DB_PORT}..."
for i in $(seq 1 60); do
    if mysqladmin ping -h "${DB_HOST}" -P "${DB_PORT}" -u"${DB_USERNAME}" -p"${DB_PASSWORD}" --silent 2>/dev/null; then
        echo "[entrypoint] MySQL listo"
        break
    fi
    sleep 1
done

# Migraciones + seed
echo "[entrypoint] corriendo migraciones + seed"
php artisan migrate --force --seed

echo "[entrypoint] arrancando: $@"
exec "$@"
