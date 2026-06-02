# Carrito Jubbler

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
Linux/macOS:        touch database/database.sqlite
Windows PowerShell: New-Item database/database.sqlite -ItemType File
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

## Estructura de base de datos

Tres tablas de dominio (más las estándar de Laravel). Migrations en `backend/database/migrations/`.

### `products`

| Columna | Tipo | Notas |
|---|---|---|
| `id` | BIGINT PK | |
| `codigo` | UNSIGNED INT UNIQUE | Código de producto del enunciado |
| `detalle` | VARCHAR(150) | Nombre |
| `precio_unitario` | DECIMAL(12,4) | **Neto, sin IVA**. 4 decimales |
| `iva` | DECIMAL(5,2) | Alícuota en % (21.00, 13.00) |
| `stock` | UNSIGNED INT | |
| `created_at` / `updated_at` | TIMESTAMP | |

### `sales`

| Columna | Tipo | Notas |
|---|---|---|
| `id` | BIGINT PK | |
| `status` | ENUM | `completed` \| `cancelled` (default `completed`) |
| `total_neto` | DECIMAL(12,2) | Suma de `subtotal_neto` de los items |
| `total_iva` | DECIMAL(12,2) | Suma de `iva_monto` de los items |
| `total` | DECIMAL(12,2) | `total_neto + total_iva` |
| `created_at` / `updated_at` | TIMESTAMP | |

### `sale_items`

| Columna | Tipo | Notas |
|---|---|---|
| `id` | BIGINT PK | |
| `sale_id` | BIGINT FK → `sales.id` | `cascadeOnDelete` |
| `product_id` | BIGINT FK → `products.id` NULL | `nullOnDelete` (sobrevive si se borra el producto) |
| `codigo` | UNSIGNED INT | **Snapshot** del producto al momento de venta |
| `detalle` | VARCHAR(150) | Snapshot |
| `precio_unitario` | DECIMAL(12,4) | Snapshot del neto |
| `iva` | DECIMAL(5,2) | Snapshot de la alícuota |
| `cantidad` | UNSIGNED INT | |
| `subtotal_neto` | DECIMAL(12,2) | `precio_unitario × cantidad` |
| `iva_monto` | DECIMAL(12,2) | `subtotal_neto × (iva / 100)` |
| `subtotal_total` | DECIMAL(12,2) | `subtotal_neto + iva_monto` |

### Decisiones de diseño

- **IVA discriminado**: `precio_unitario` se guarda neto, el IVA se calcula aparte. Convención AR + necesario para grabar en ERP.
- **Snapshot en `sale_items`**: cada item copia código/detalle/precio/iva del producto al momento de la venta. Si después se actualiza el precio en `products`, las ventas históricas no cambian.
- **`DECIMAL(12,4)` en `precio_unitario`**: evita pérdida de precisión cuando el precio viene con más decimales (ej. `334.336`).
- **`bcmath`** en `app/Services/SaleService.php`: toda la aritmética de plata usa BCMath, sin floats.
- **`lockForUpdate`** sobre los productos al cerrar la venta: previene race condition de stock entre ventas concurrentes.
- **`product_id` nullable**: si el producto se borra en el futuro, las ventas históricas siguen siendo legibles desde el snapshot.
- **`iva_por_alicuota`** en `GET /api/sales/{id}`: agrupa el IVA por alícuota (21%, 13%) — formato típico para ERP / facturación AFIP.

## Ejemplos curl

```bash
# 1. Listar productos
curl http://localhost:8000/api/products

# 2. Crear venta (2 manzanas + 1 pera). product_id depende del orden de seed
curl -X POST http://localhost:8000/api/sales \
  -H "Content-Type: application/json" \
  -d '{"items":[{"product_id":1,"cantidad":2},{"product_id":3,"cantidad":1}]}'

# 3. Detalle ERP-ready de la venta
curl http://localhost:8000/api/sales/1

# 4. Listar todas las ventas
curl http://localhost:8000/api/sales

# 5. Reponer stock original (idempotente)
curl -X POST http://localhost:8000/api/admin/reseed
```

Respuesta abreviada de `GET /api/sales/1`:

```json
{
  "data": {
    "id": 1,
    "fecha": "2026-06-02T12:34:56Z",
    "status": "completed",
    "items": [
      {
        "codigo": 324, "detalle": "Manzanas", "cantidad": 2,
        "precio_unitario_neto": "500.2500", "iva_porcentaje": "21.00",
        "subtotal_neto": "1000.50", "iva_monto": "210.11", "subtotal_total": "1210.61"
      }
    ],
    "totales": {
      "neto": "1000.50", "iva": "210.11", "total": "1210.61",
      "iva_por_alicuota": { "21.00": "210.11" }
    }
  }
}
```

