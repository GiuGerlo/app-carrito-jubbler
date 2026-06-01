# Carrito Jubbler — Ecommerce Mock

Prueba técnica. Vue 3 + Laravel 11 + MySQL 8 corriendo en Docker.

## Requisitos

- Docker Desktop (incluye Docker Compose v2)

Nada más. No hace falta tener PHP, Composer, Node ni MySQL instalados en el host.

## Levantar el proyecto

```bash
docker compose up --build
```

Primera vez tarda unos minutos (descarga imágenes, instala dependencias, corre migraciones y seeder). Cuando termine:

- Frontend: http://localhost:5173
- API: http://localhost:8000/api

## Resetear todo (incluida la DB)

```bash
docker compose down -v
docker compose up --build
```

## Endpoints

| Método | Ruta | Descripción |
|---|---|---|
| GET | `/api/products` | Lista productos disponibles |
| POST | `/api/sales` | Crea una venta |
| GET | `/api/sales/{id}` | Detalle ERP-ready de una venta |

(Sección completa con ejemplos curl al finalizar la implementación.)
