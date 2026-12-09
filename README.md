# NsSec Academy

Plataforma web de formación y servicios tecnológicos construida con Laravel. Reúne cursos, publicaciones, gestión de usuarios y creadores, certificados, pagos y recursos para estudiantes.

La portada también incluye un tablero SOC demostrativo: su radar, métricas y eventos son simulados y no se conectan a redes ni ejecutan escaneos.

## Funcionalidades

- Catálogo de cursos, inscripción, contenido por niveles y cuestionarios.
- Paneles para estudiantes, creadores y administración.
- Publicaciones y casos de éxito.
- Certificados descargables con códigos QR.
- Registro, inicio de sesión, verificación de correo y recuperación de contraseña.
- Formularios de contacto y newsletter.
- Integraciones opcionales como Google OAuth, Stripe y PayPal; requieren configuración propia.

## Tecnologías

- PHP 8.2 o superior y Laravel 12.
- Composer para dependencias PHP.
- Node.js y npm para Vite, Tailwind CSS y recursos del frontend.
- SQLite como conexión predeterminada de la configuración, con soporte también para MySQL, MariaDB, PostgreSQL y SQL Server.

## Requisitos

- PHP 8.2+ con las extensiones requeridas por Laravel y las dependencias del proyecto.
- Composer.
- Node.js y npm.
- Una base de datos configurada para el entorno local.

## Instalación local en Windows

Desde PowerShell, clona el repositorio y entra a su carpeta:

```powershell
git clone https://github.com/whaomi23/NsSec-Academy.git
Set-Location .\NsSec-Academy
```

Instala las dependencias y crea el archivo local de configuración:

```powershell
composer install
Copy-Item .env.example .env
php artisan key:generate
npm install
```

Edita `.env` y configura la base de datos y los servicios que vayas a utilizar. Para SQLite, configura `DB_CONNECTION=sqlite` y crea el archivo de base de datos si aún no existe:

```powershell
if (-not (Test-Path .\database\database.sqlite)) {
    New-Item -ItemType File .\database\database.sqlite | Out-Null
}
```

Ejecuta las migraciones, crea el enlace de almacenamiento y compila los recursos:

```powershell
php artisan migrate
php artisan storage:link
npm run build
```

Para desarrollo, `composer run dev` inicia el servidor, Vite y los procesos de cola y logs definidos por el proyecto:

```powershell
composer run dev
```

También puedes iniciar el servidor y Vite por separado, cada uno en su propia terminal:

```powershell
php artisan serve
npm run dev
```

La aplicación quedará disponible normalmente en `http://127.0.0.1:8000`.

## Pruebas

Ejecuta la suite de pruebas con:

```powershell
composer test
```

O directamente con Artisan:

```powershell
php artisan test
```

La configuración de pruebas usa SQLite en memoria.

## Estructura principal

| Ruta | Contenido |
| --- | --- |
| `app/` | Controladores, modelos, middleware y lógica de la aplicación |
| `database/` | Migraciones, seeders y factories |
| `resources/views/` | Vistas Blade |
| `resources/css/` y `resources/js/` | Recursos del frontend |
| `routes/web.php` | Rutas web |
| `tests/` | Pruebas feature y unitarias |

## Configuración y seguridad

- `.env` contiene configuración local y credenciales; está excluido de Git. No lo compartas ni lo subas al repositorio.
- Usa `.env.example` como plantilla y agrega credenciales propias solamente en `.env`.
- Las integraciones externas deben configurarse antes de habilitarlas. No uses credenciales de producción en desarrollo.
- No cargues datos reales o sensibles en el tablero SOC demostrativo.

## Solución de problemas

- **`Could not open input file: artisan`**: ejecuta los comandos desde la raíz del proyecto, donde se encuentra `artisan`.
- **No se encuentra `vendor/autoload.php`**: ejecuta `composer install` desde la raíz.
- **Error de base de datos**: revisa las variables `DB_*` de `.env`, confirma que el servicio esté disponible y vuelve a ejecutar `php artisan migrate`.
- **Error 500**: revisa `storage/logs/laravel.log`, confirma que `APP_KEY` esté generado y limpia cachés con `php artisan optimize:clear`.
- **Advertencia de `memory_limit` en PHP CLI**: revisa qué `php.ini` utiliza la terminal con `php --ini`. No configures `memory_limit=0`; usa un límite positivo o `-1` si se requiere memoria ilimitada.
