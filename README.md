# Pastelería Diogo — Backend (API Laravel + MySQL con Docker)

Backend del sistema web desacoplado de **Pastelería Diogo**, desarrollado con Laravel y conectado a una base de datos MySQL 8.0 containerizada con Docker. Expone los servicios y endpoints consumidos por el frontend independiente en Vue.js, incluyendo gestión de productos, pedidos, reclamos y generación/registro de diseños de tortas personalizados con IA.

---

## Arquitectura del Sistema

El sistema está dividido en repositorios independientes:

* **Backend (`pasteleria-diogo-backend`)**: API y lógica de negocio en Laravel, persistencia en MySQL 8.0 mediante Docker (`docker-compose.yml` con servicio `db` y contenedor `mysql_sistema`).
* **Frontend (`SISTEMA-DE-PASTELERIA-DIOGO-FRONTEND`)**: Aplicación web desacoplada en Vue.js que consume la API del backend.

---

## Levantar la Base de Datos con Docker

El archivo `docker-compose.yml` ubicado en la raíz de este repositorio define el servicio de base de datos MySQL:

* **Servicio:** `db`
* **Nombre de contenedor:** `mysql_sistema`
* **Imagen:** `mysql:8.0`
* **Base de datos:** `diogo`
* **Puerto expuesto:** `3306:3306`
* **Volumen persistente:** `db_data:/var/lib/mysql`
* **Contraseña root:** Configurada mediante `${DB_ROOT_PASSWORD:-3456}` (puedes sobrescribir `DB_ROOT_PASSWORD` en tu entorno local sin subir secretos al repositorio).

Para iniciar el contenedor en segundo plano:

```bash
docker compose up -d
```

Para verificar que esté activo:

```bash
docker ps
```

---

## Requisitos e Instalación Local

### Requisitos previos

* PHP (compatible con tu versión de Laravel y PHP 8.5+) y Composer.
* Docker Desktop con soporte para `docker compose`.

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

   Por defecto, el backend quedará disponible en `[http://127.0.0.1:8000](http://127.0.0.1:8000)`.

---

## Estructura Principal del Backend

```text
pasteleria-diogo-backend/
├── app/
│   ├── Http/Controllers/
│   │   ├── AiGenerationController.php
│   │   ├── Api/
│   │   │   ├── AboutTeamController.php
│   │   │   ├── CakeDesignController.php
│   │   │   └── HistorialTortaController.php
│   │   ├── AuthController.php
│   │   ├── Controller.php
│   │   ├── CustomizationOptionController.php
│   │   ├── OrderController.php
│   │   ├── ProductController.php
│   │   └── ReclamoController.php
│   ├── Models/
│   │   ├── AiGeneration.php
│   │   ├── CakeDesign.php
│   │   ├── CustomizationOption.php
│   │   ├── Order.php
│   │   ├── Product.php
│   │   ├── Reclamo.php
│   │   └── User.php
│   └── Providers/
├── bootstrap/
├── config/
│   ├── database.php
│   ├── services.php
│   └── session.php
├── database/
│   ├── factories/UserFactory.php
│   ├── migrations/
│   │   ├── 0001_01_01_000000_create_users_table.php
│   │   ├── 0001_01_01_000001_create_cache_table.php
│   │   ├── 0001_01_01_000002_create_jobs_table.php
│   │   ├── 2026_09_22_031337_create_customization_options_table.php
│   │   ├── 2026_09_22_031352_create_products_table.php
│   │   ├── 2026_09_22_031403_create_ai_generations_table.php
│   │   ├── 2026_09_22_031414_create_orders_table.php
│   │   ├── 2026_09_22_031430_create_order_items_table.php
│   │   ├── 2026_09_22_032211_create_personal_access_tokens_table.php
│   │   ├── 2026_11_12_025600_create_reclamos_table.php
│   │   ├── 2026_12_01_215451_add_sabor_to_products_table.php
│   │   ├── 2026_12_01_220450_create_cake_designs_table.php
│   │   └── 2026_12_01_222739_add_reuse_counter_to_cake_designs_table.php
│   └── seeders/
│       ├── DatabaseSeeder.php
│       ├── PasteleriaSeeder.php
│       └── ProductSeeder.php
├── public/
│   ├── index.php
│   └── storage/
├── routes/
│   ├── api.php
│   ├── console.php
│   └── web.php
├── storage/
│   └── app/public/tortas/
├── tests/
├── composer.json
├── docker-compose.yml
├── package.json
├── phpunit.xml
├── README.md
└── vite.config.js
```

* `app/Http/Controllers/` — Controladores de autenticación (`AuthController`), opciones de personalización (`CustomizationOptionController`), pedidos (`OrderController`), productos (`ProductController`), reclamos (`ReclamoController`), generación con IA (`AiGenerationController`) y endpoints de tortas y equipo (`Api/CakeDesignController.php`, `Api/HistorialTortaController.php`, `Api/AboutTeamController.php`).
* `app/Models/` — Modelos Eloquent (`AiGeneration`, `CakeDesign`, `CustomizationOption`, `Order`, `Product`, `Reclamo`, `User`).
* `config/` — Configuración de base de datos (`database.php`), servicios externos (`services.php`, sin integraciones en desuso) y manejo de sesiones (`session.php`).
* `database/migrations/` — Migraciones de tablas y columnas (`users`, `password_reset_tokens`, `sessions`, `cache`, `cache_locks`, `jobs`, `job_batches`, `failed_jobs`, `customization_options`, `products`, `ai_generations`, `orders`, `order_items`, `personal_access_tokens`, `reclamos`, `sabor` en `products`, `cake_designs` y contador de reutilización en `cake_designs`).
* `database/seeders/` — Datos iniciales y de catálogo (`DatabaseSeeder`, `PasteleriaSeeder`, `ProductSeeder`), respaldados por `database/factories/UserFactory.php`.
* `public/index.php` — Punto de entrada HTTP de Laravel que inicializa la aplicación y procesa las peticiones.
* `routes/` — Rutas REST de la aplicación en `api.php`, comandos CLI en `console.php` y ruta web base en `web.php`.
* `storage/app/public/tortas/` — Imágenes generadas o almacenadas de tortas (`cake_*.jpg`).
* `docker-compose.yml` — Definición del servicio MySQL 8.0.

---

## Buenas Prácticas y Seguridad

* Los archivos `.env` y carpetas de dependencias (`vendor/`, `node_modules/`) están excluidos mediante `.gitignore` para no exponer credenciales ni archivos pesados en GitHub.
* Se recomienda mantener credenciales sensibles únicamente en entornos locales o variables de entorno seguras.

---

## Historial de Versiones

### v1.7.0 — Consistencia de Endpoints, Cotización y Flujo de Tortas con IA (07/12/2026)

* **API y controladores:** Alineación y soporte de parámetros en generación, cotización y persistencia de diseños e historial de tortas consumidos por el flujo de 6 pasos del frontend.
* **Documentación y mantenimiento:** Actualización de `README.md` y sincronización del repositorio en GitHub.

### v1.6.0 — Compatibilidad PHP 8.5 y Poblamiento de Opciones de Personalización (03/12/2026)

* **Configuración de base de datos (`config/database.php`):** Ajuste de opciones PDO para evitar avisos de obsolescencia de `PDO::MYSQL_ATTR_SSL_CA` en PHP 8.5+ que afectaban respuestas JSON.
* **Seeders (`database/seeders/DatabaseSeeder.php`):** Incorporación de `PasteleriaSeeder::class` dentro de `DatabaseSeeder::run()` para poblar `customization_options` junto con el catálogo de productos.

### v1.5.0 — Depuración, Sincronización de Esquemas y Limpieza de Rutas (03/12/2026)

* **Configuración y punto de entrada:** Limpieza de `config/services.php` (retiro de integración Gemini no utilizada), revisión de `config/session.php` y verificación de `public/index.php`.
* **Migraciones, factory y seeders:** Revisión e indexación de migraciones (`users`, `sessions`, `cache`, `jobs`, `customization_options`, `products`, `ai_generations`, `orders`, `order_items`, `personal_access_tokens`, `reclamos`, `sabor` en `products`, `cake_designs` y contador de reutilización en `cake_designs`), ajuste de `UserFactory.php` y alineación/idempotencia en `DatabaseSeeder.php`, `PasteleriaSeeder.php` y `ProductSeeder.php`.
* **Rutas y documentación:** Limpieza y orden de `routes/api.php`, verificación de `routes/console.php` y `routes/web.php`, y actualización de `README.md`.

### v1.4.0 — Persistencia Real del Historial de Tortas y Ajustes Finales (01/12/2026 – 02/12/2026)

* **Persistencia real del historial de tortas:** Reemplazo de datos simulados/ficticios por registros reales y persistentes en la base de datos de Laravel, permitiendo registrar, consultar y reutilizar diseños generados al instante junto con la personalización asistida por IA.
* **Cálculo y filtros del sistema:** Avances en precios dinámicos, filtros de búsqueda de productos, cálculo automático de precios según características de la torta (`DisenoController.php`) y corrección de rutas/errores 404 en Laravel.

### v1.3.0 — Personalización con IA, Pedidos y Flujo de Compra (12/11/2026 – 30/11/2026)

* **Módulo de diseño con IA:** Desarrollo y revisión de generación de imágenes personalizadas (`AiGenerationController.php`, integración con Cloudflare Workers AI y revisión de opciones de generación).
* **Pedidos y base de datos:** Avances en el registro de pedidos (`guardar_pedido.php` / tabla de pedidos y esquema de tablas en MySQL), subida de imágenes de referencia y respuesta de confirmación.

### v1.2.0 — Seguridad frente a Inyección SQL (02/11/2026)

* Pruebas y correcciones de seguridad en el backend frente a vulnerabilidades de inyección SQL.

### v1.1.0 — Prototipo de Personalización y Primeros Formularios (27/10/2026)

* Definición de recursos visuales y estructura de personalización para tamaños, ingredientes, rellenos y decoración.

### v1.0.0 — Arquitectura Desacoplada y Base de Datos Inicial (04/06/2026 – 09/2026)

* Definición de la arquitectura desacoplada del sistema y modelo de negocio de Diogo (iniciado previamente bajo la base de Tortas Shana).
* Diseño de las tablas principales en MySQL (`usuarios`, `productos`, `pedidos`, `detalle de pedido`, `estados de pedido`, `categorías` y `carrito`) y configuración del entorno (`docker-compose.yml` con MySQL 8.0 / XAMPP / PHP 8.4).
