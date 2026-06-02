# Carrito Jubbler — Ecommerce Mock

Prueba técnica. Vue 3 + Laravel 11 + MySQL 8 corriendo en Docker.

## Requisitos

- Docker Desktop (incluye Docker Compose v2)

Nada más. No hace falta tener PHP, Composer, Node ni MySQL instalados en el host.

## Levantar el proyecto

```bash
docker compose up --build
```

- Frontend: http://localhost:5173
- API: http://localhost:8000/api

### Primer arranque

El **primer** `docker compose up --build` tarda **~3-5 minutos**: descarga las imágenes base (MySQL, PHP, Node), compila las extensiones de PHP e instala las dependencias de Composer y npm. Es normal y ocurre una sola vez.

- Los arranques siguientes (sin `--build`, o con las imágenes ya cacheadas) levantan en segundos.
- El frontend levanta antes que la API. Si abrís http://localhost:5173 enseguida, la web muestra **"Levantando el servidor…"** y entra sola en cuanto la API responde — no hace falta refrescar.
- Si querés seguir el progreso, esperá en los logs el mensaje del backend: `Server running on http://0.0.0.0:8000`.

## Resetear todo (incluida la DB)

```bash
docker compose down -v
docker compose up --build
```

## Opción B: sin Docker (instalación manual)

Si preferís correrlo nativo. Usa **SQLite** (archivo local), así que **no necesitás instalar ningún motor de base de datos**.

**Requisitos:**
- PHP **8.2+** con extensiones `pdo_sqlite`, `bcmath`, `mbstring` (vienen habilitadas por defecto)
- **Composer 2**
- **Node 20+** (probado con 24) y npm

**Backend (Laravel) — usa SQLite:**

```bash
cd backend
cp .env.example .env          # ya trae DB_CONNECTION=sqlite, sin MySQL
# Crear el archivo de base SQLite:
#   Linux/macOS:        touch database/database.sqlite
#   Windows PowerShell: New-Item database/database.sqlite -ItemType File
composer install
php artisan key:generate
php artisan migrate --seed
php artisan serve             # http://localhost:8000
```

`routes/api.php` ya está en el repo, así que no hace falta `php artisan install:api`.

**Frontend (Vue) — en otra terminal:**

```bash
cd frontend
npm install
npm run dev                   # http://localhost:5173
```

El frontend apunta por defecto a `http://localhost:8000/api` (no requiere `.env`). Si tu backend corre en otra URL, copiá `cp .env.example .env` y editá `VITE_API_URL`.

**Notas:**
- Docker usa MySQL; este modo manual usa SQLite. Son independientes.
- Levantá el backend antes que el frontend (igual el front reintenta solo mientras la API no responde).
- Reset de datos: `php artisan migrate:fresh --seed`.

## Endpoints

| Método | Ruta | Descripción |
|---|---|---|
| GET | `/api/products` | Lista productos disponibles |
| POST | `/api/admin/reseed` | Repone el stock original (idempotente) |
| GET | `/api/sales` | Lista todas las ventas |
| POST | `/api/sales` | Crea una venta |
| GET | `/api/sales/{id}` | Detalle ERP-ready de una venta |

(Sección completa con ejemplos curl al finalizar la implementación.)
