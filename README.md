# Agenda de Contactos Full Stack

Aplicación web desacoplada para gestionar contactos por usuario. El frontend en Vue 3 consume una API REST en PHP/MySQL mediante peticiones HTTP, autenticación por token Bearer y carga de imágenes.

## Equipo

| Integrante | Rol | Responsabilidades |
|---|---|---|
| Sebastian Emiliano Anzueto Escobar | Backend / Pruebas / Despliegue | Endpoints PHP, base de datos, pruebas, despliegue y configuración |
| Cesar Francisco Salazar Sanchez | Frontend / Backend | Vistas Vue, integración con la API y apoyo en backend |
| Manuel de Jesus Flores de la Cruz | Frontend / Backend | Vistas Vue, integración con la API y apoyo en backend |

> Todos los integrantes deben tener commits visibles en GitHub.

## Enlaces

- Repositorio: https://github.com/Yatusabe01/agenda-contactos-fp
- Frontend (GitHub Pages): https://yatusabe01.github.io/Agenda-de-Contactos/
- Backend (hosting PHP / API): https://agenda-contactos.alwaysdata.net/backend/api

## Arquitectura

```text
agenda-contactos-fp/
├── frontend/                  # Vue 3 + Vite + Vue Router + Pinia
│   ├── public/config.json     # URL base del backend (runtime)
│   └── src/
│       ├── config/            # Lectura de config.json y cliente HTTP
│       ├── services/          # Consumo de endpoints
│       ├── stores/            # Sesión/token en Pinia + localStorage
│       ├── router/            # Rutas y guards
│       └── views/             # Login, registro, contactos y perfil
├── backend/
│   ├── schema.sql             # Tablas usuarios y contactos
│   └── api/
│       ├── auth/              # login, registrar, perfil, editar, logout
│       ├── contactos/         # listar, detalle, crear, actualizar, eliminar
│       ├── config/            # database.php, cors.php, auth.php, helpers.php
│       └── uploads/           # Fotos de usuarios/contactos
└── README.md
```

## Tecnologías

- Frontend: Vue 3 (Composition API + `<script setup>`), Vue Router, Pinia, Vite.
- Backend: PHP 7.4+ / 8+, PDO, MySQL.
- Auth: token propietario en BD, enviado como `Authorization: Bearer TOKEN`.

## Requisitos

- Bun (o Node.js) para el frontend.
- PHP 7.4+ con extensiones `pdo_mysql`, `fileinfo`, `mbstring`.
- MySQL 5.7+ / 8+.
- Servidor web para PHP (Apache/Nginx) o `php -S` para desarrollo local.

## Ejecución local

### 1. Base de datos

1. Crea una base de datos MySQL.
2. Importa `backend/schema.sql`.
3. Configura credenciales locales en `backend/api/config/database.php`:

```php
define('DB_HOST', 'localhost');
define('DB_NAME', 'agenda_contactos_db');
define('DB_USER', 'tu_usuario');
define('DB_PASS', 'tu_contrasena');
```

> No subas credenciales reales al repositorio.

### 2. Backend (API PHP)

Desde la raíz del proyecto:

```bash
php -S localhost:8000 -t backend
```

La API queda disponible en:

```text
http://localhost:8000/api
```

Comprobación rápida (sin token debe responder JSON con `success: false`):

```bash
curl http://localhost:8000/api/contactos/listar.php
```

### 3. Frontend (Vue)

Configura la URL del backend en `frontend/public/config.json`:

```json
{
    "API_URL": "http://localhost:8000/api"
}
```

Luego instala y levanta:

```bash
cd frontend
bun install
bun run dev
```

Abre la URL que muestra Vite (normalmente `http://localhost:5173`).

Build de producción:

```bash
cd frontend
bun run build
bun run preview
```

## Despliegue

- **Frontend:** GitHub Pages. Antes de publicar, deja `frontend/public/config.json` apuntando al backend público.
- **Backend:** hosting PHP real con MySQL y acceso público por HTTPS (no localhost, no ngrok, no hosting con bloqueo anti-bot como InfinityFree).
- **Interoperabilidad:** solo se debe cambiar `API_URL` en `frontend/public/config.json`; no recompilar ni modificar código.

## Endpoints principales

| Método | Endpoint | Descripción |
|---|---|---|
| POST | `/api/auth/login.php` | Login, devuelve token y usuario |
| POST | `/api/auth/registrar.php` | Registro con foto opcional |
| GET | `/api/auth/perfil.php` | Perfil autenticado |
| POST | `/api/auth/editar.php` | Actualiza perfil |
| POST | `/api/auth/logout.php` | Invalida token |
| GET | `/api/contactos/listar.php` | Lista contactos del usuario |
| GET | `/api/contactos/detalle.php?id=` | Detalle de contacto |
| POST | `/api/contactos/crear.php` | Crea contacto (foto obligatoria) |
| POST | `/api/contactos/actualizar.php` | Actualiza contacto |
| POST | `/api/contactos/eliminar.php` | Elimina contacto |

## Notas de seguridad

- Consultas SQL con PDO + prepared statements.
- Contraseñas con `password_hash()` / `password_verify()`.
- Token aleatorio con expiración en BD.
- CORS habilitado para consumo desde GitHub Pages.
- Aislamiento por `usuario_id`: un usuario solo accede a sus propios contactos.
- No expone errores internos de BD al cliente.
