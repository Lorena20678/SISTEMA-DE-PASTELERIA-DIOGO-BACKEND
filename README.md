# 🍰 Pastelería Diogo — Backend (API Laravel + MySQL con Docker)

Backend del sistema web desacoplado de **Pastelería Diogo**, desarrollado con **Laravel** y conectado a una base de datos **MySQL 8.0** containerizada con **Docker**. Expone los servicios y endpoints consumidos por el frontend independiente en **Vue.js**, incluyendo gestión de productos, pedidos, reclamos y generación/registro de diseños de tortas personalizados con IA.

---

## 🏗️ Arquitectura del Sistema

El sistema está dividido en repositorios independientes:

- **Backend (`pasteleria-diogo-backend`):** API y lógica de negocio en Laravel, persistencia en MySQL 8.0 mediante Docker (`docker-compose.yml` con servicio `db` y contenedor `mysql_sistema`).
- **Frontend (`SISTEMA-DE-PASTELERIA-DIOGO-FRONTEND`):** Aplicación web desacoplada en Vue.js que consume la API del backend.

---

## 🐳 Levantar la Base de Datos con Docker

El archivo `docker-compose.yml` ubicado en la raíz de este repositorio define el servicio de base de datos MySQL:

- **Servicio:** `db`
- **Nombre de contenedor:** `mysql_sistema`
- **Imagen:** `mysql:8.0`
- **Base de datos:** `diogo`
- **Puerto expuesto:** `3306:3306`
- **Volumen persistente:** `db_data:/var/lib/mysql`
- **Contraseña root:** Configurada mediante `${DB_ROOT_PASSWORD:-3456}` (puedes sobrescribir `DB_ROOT_PASSWORD` en tu entorno local sin subir secretos al repositorio).

Para iniciar el contenedor en segundo plano:

```bash
docker compose up -d
```

Para verificar que esté activo:

```bash
docker ps
```

---

## ⚙️ Requisitos e Instalación Local

### Requisitos previos
- PHP (compatible con tu versión de Laravel) y Composer
- Docker Desktop con soporte para `docker compose`

### Pasos de instalación

1. **Instalar dependencias de PHP:**

   ```bash
   composer install
   ```

2. **Configurar variables de entorno:**

   Copia `.env.example` a `.env` y genera la clave de aplicación:

   ```bash
   cp .env.example .env
   php artisan key:generate
   ```

   Configura en `.env` la conexión a la base de datos MySQL levantada con Docker:

   ```env
   DB_CONNECTION=mysql
   DB_HOST=127.0.0.1
   DB_PORT=3306
   DB_DATABASE=diogo
   DB_USERNAME=root
   DB_PASSWORD=3456
   ```
   *(Ajusta `DB_PASSWORD` si definiste un valor distinto para `DB_ROOT_PASSWORD`.)*

3. **Ejecutar migraciones y seeders:**

   ```bash
   php artisan migrate --seed
   ```
   *(Si prefieres correr solo las migraciones, usa `php artisan migrate`.)*

4. **Iniciar el servidor de desarrollo:**

   ```bash
   php artisan serve
   ```

   Por defecto, el backend quedará disponible en `http://127.0.0.1:8000`.

---

## 📁 Estructura Principal del Backend

- `app/Http/Controllers/` — Controladores de autenticación, productos, pedidos, opciones de personalización, reclamos y diseño de tortas con IA (`Api/CakeDesignController.php`).
- `app/Models/` — Modelos Eloquent (`Product`, `Order`, `OrderItem`, `CustomizationOption`, `AiGeneration`, `Reclamo`, `User`).
- `database/migrations/` — Esquema de tablas de la base de datos `diogo`.
- `database/seeders/` — Datos iniciales y de prueba (`DatabaseSeeder`, `PasteleriaSeeder`, `ProductSeeder`).
- `routes/api.php` — Definición de rutas de la API.
- `docker-compose.yml` — Definición del servicio MySQL 8.0.

---

## 🔒 Buenas Prácticas y Seguridad

- Los archivos `.env` y carpetas de dependencias (`vendor/`, `node_modules/`) están excluidos mediante `.gitignore` para no exponer credenciales ni archivos pesados en GitHub.
- Se recomienda mantener credenciales sensibles únicamente en entornos locales o variables de entorno seguras.

## 📋 Historial de Versiones

### v1.4.0 — Persistencia real del historial de tortas y ajustes finales (01/12/2026 – 02/12/2026)
- **Persistencia real del historial de tortas:** Reemplazo de datos simulados/ficticios por registros reales y persistentes en la base de datos de Laravel, permitiendo registrar, consultar y reutilizar diseños generados al instante junto con la personalización asistida por IA.
- **Cálculo y filtros del sistema:** Avances en precios dinámicos, filtros de búsqueda de productos, cálculo automático de precios según características de la torta (`DisenoController.php`) y corrección de rutas/errores 404 en Laravel.

### v1.3.0 — Personalización con IA, pedidos y flujo de compra (12/11/2026 – 30/11/2026)
- **Módulo de diseño con IA:** Desarrollo y revisión de generación de imágenes personalizadas (`AiGenerationController.php`, integración con Cloudflare Workers AI y revisión de opciones de generación).
- **Pedidos y base de datos:** Avances en el registro de pedidos (`guardar_pedido.php` / tabla de pedidos y esquema de tablas en MySQL), subida de imágenes de referencia y respuesta de confirmación.

### v1.2.0 — Seguridad frente a inyección SQL (02/11/2026)
- Pruebas y correcciones de seguridad en el backend frente a vulnerabilidades de inyección SQL.

### v1.1.0 — Prototipo de personalización y primeros formularios (27/10/2026)
- Definición de recursos visuales y estructura de personalización para tamaños, ingredientes, rellenos y decoración.

### v1.0.0 — Arquitectura desacoplada y base de datos inicial (04/06/2026 – 09/2026)
- Definición de la arquitectura desacoplada del sistema y modelo de negocio de **Diogo** (anteriormente iniciado con el prototipo/base de **Tortas Shana**).
- Diseño de las tablas principales en MySQL (usuarios, productos, pedidos, detalle de pedido, estados de pedido, categorías y carrito) y configuración del entorno (`docker-compose.yml` con MySQL 8.0 / XAMPP / PHP 8.4).

### Funcionalidades pendientes o por verificar
- Verificación completa del registro/seguimiento de pedidos, panel administrativo y estados de pedido en producción/pruebas finales.
- Confirmación de almacenamiento y calidad final de imágenes generadas por IA en todos los escenarios.
