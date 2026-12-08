# Geli — Gestión de Ligas

Aplicación web construida con **Laravel 13**, **PHP**, **Vite** y **Tailwind CSS**, estructurada desde el inicio en dos secciones separadas: una **zona pública** y un **panel administrativo**.

## Arquitectura del proyecto

El proyecto separa de forma independiente las vistas, parciales y rutas de cada área:

* **Rutas (`routes/web.php`):**
  * Zona pública bajo el prefijo `/` y nombres `public.*` (por ejemplo, `public.home`).
  * Zona administrativa bajo el prefijo `/admin` y nombres `admin.*` (por ejemplo, `admin.dashboard`).
* **Layouts (`resources/views/layouts/`):**
  * `public.blade.php`: estructura base para la vista pública.
  * `admin.blade.php`: estructura base para el panel administrativo.
* **Parciales (`resources/views/partials/`):**
  * `partials/public/`: navegación (`navbar.blade.php`) y pie de página (`footer.blade.php`) públicos.
  * `partials/admin/`: barra lateral (`sidebar.blade.php`) y barra superior (`navbar.blade.php`) administrativas.
* **Vistas (`resources/views/`):**
  * `public/home.blade.php` y `admin/dashboard.blade.php`.
* **Estilos y compilación:** clases utilitarias de **Tailwind CSS** cargadas mediante `@vite(['resources/css/app.css', 'resources/js/app.js'])`, sin plantillas externas acopladas.

## Requisitos previos

* PHP (compatible con Laravel 13) y Composer
* Node.js y npm

## Instalación y puesta en marcha local

1. **Instalar dependencias de PHP y Node:**
   ```bash
   composer install
   npm install

## Configurar el entorno:

1. **Copia .env.example a .env si aún no existe**
    
2. **Generar la clave de aplicación:**
    ```bash
    php artisan key:generate

3. **Compilar / servir activos con Vite:**
    Para desarrollo en vivo (mantén esta terminal activa):

    ```bash
    npm run dev
    
    O para generar el build estático (public/build/manifest.json):
    ```bash
    npm run build

3. **Levantar el servidor de Laravel:**
    ```bash
    php artisan serve

**Rutas de verificación**
    Sitio público: http://127.0.0.1:8000/

    Panel administrativo: http://127.0.0.1:8000/admin