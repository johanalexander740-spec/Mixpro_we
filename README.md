# MIXPRO

Sitio público en Laravel 12 con catálogo de productos, páginas por aplicación, formulario de cotización y panel Filament protegido en `/admin`. El contenido se renderiza en el servidor; JavaScript se usa solo para animaciones progresivas.

## Requisitos

- PHP 8.2 o superior con las extensiones habituales de Laravel y `pdo_mysql` (`pdo_sqlite` también para ejecutar las pruebas).
- Composer 2.
- Node.js y npm.
- MySQL 8 (o MariaDB compatible).

En esta instalación local, `.env` (ignorado por Git) usa SQLite en el perfil del usuario; `.env.example` conserva MySQL como configuración para el proyecto y el despliegue. En una instalación limpia, configura `.env` con una base MySQL creada previamente.

## Instalación local

Desde la carpeta del proyecto:

```powershell
composer install
Copy-Item .env.example .env
```

Edita `.env` con el nombre de una base MySQL previamente creada y el usuario/contraseña locales. No copies credenciales reales a `.env.example`.

```powershell
php artisan key:generate
php artisan migrate --seed
php artisan storage:link
npm install
npm run build
php artisan test
php artisan serve
```

Abre `http://127.0.0.1:8000`. Los datos iniciales de MIXCEL, MIXPOL, MIXKAOL y MIXADD se cargan con `DatabaseSeeder`. Las especificaciones de MIXPRO HPMC 200A y 150B se publican desde sus fichas técnicas; otros valores aún no confirmados se conservan señalados como pendientes.

## Administrador

Crea la primera cuenta con:

```powershell
php artisan make:filament-user
```

El asistente solicita nombre, correo y contraseña. Luego inicia sesión en `/admin`. El panel permite gestionar productos, textos del sitio, imágenes, PDF de fichas técnicas, SEO y el estado de solicitudes de cotización. Las solicitudes entrantes quedan en MySQL y no se envían por correo automáticamente en esta primera versión.

## Edición del contenido y del diseño

- Portada y textos visibles: `resources/views/home.blade.php`; los valores principales están en `site_settings` y se editan en **Contenido → Textos del sitio**.
- Menú, pie, tarjetas y formulario: `resources/views/components/`.
- Catálogo, ficha y aplicaciones: `resources/views/products/` y `resources/views/applications/`.
- Estilos responsive: `resources/css/app.css`.
- Animaciones progresivas: `resources/js/app.js`.
- Logo fijo: `public/images/mixpro-logo.png`.
- Fotografías de producto: súbelas desde **Contenido → Productos → Imagen del producto** en Filament; aparecerán en las tarjetas del catálogo y en la ficha de producto. Las áreas de portada, los dos grados HPMC y experiencia de planta quedan reservadas hasta contar con fotografías reales; sus vistas están en `resources/views/home.blade.php`. No se usan ilustraciones de producto inventadas.
- Fichas y contenido técnico HPMC: edición de la comparación y recomendaciones en `resources/views/home.blade.php`; documentos descargables en `public/documentos/fichas-tecnicas/`.
- Paleta visual y responsive: variables al inicio de `resources/css/app.css`; Inter se carga desde `resources/views/layouts/app.blade.php`.
- Datos de aplicaciones: `config/mixpro.php`.

La referencia original, sin alterar, está en `referencia/index.html`.

## Base de datos y rutas públicas

Configura MySQL en `.env`; el proyecto deja MySQL como conexión predeterminada. Rutas principales:

- `/` portada
- `/productos` catálogo
- `/productos/mixcel-hpmc` ficha de MIXCEL
- `/aplicaciones` y `/aplicaciones/{slug}`
- `/contacto` formulario de cotización
- `/sitemap.xml` mapa XML dinámico
- `/admin` panel autenticado

## GitHub y credenciales

1. Revisa `git status` y confirma que `.env`, `vendor/`, `node_modules/` y `public/build/` no estén incluidos.
2. Solo versiona `.env.example` con valores de ejemplo; `.gitignore` excluye `.env`.
3. Si una credencial real se subió por error, rotarla en el servicio correspondiente; quitarla del último commit no la invalida.
4. Sube el código sin `vendor/` ni `node_modules/`; en cada entorno ejecuta `composer install --no-dev --optimize-autoloader`, `npm ci` y `npm run build`.

## cPanel

Configura el *Document Root* del dominio directamente en la carpeta `public/` de este proyecto, nunca en la raíz del repositorio. La raíz privada debe quedar fuera del directorio público. Si el proveedor no permite cambiar el *Document Root*, pide que lo ajuste el administrador del hosting en vez de exponer `app/`, `.env`, `vendor/` o `storage/`.

En el servidor, carga `.env` fuera de Git con `APP_ENV=production`, `APP_DEBUG=false`, `APP_URL` HTTPS, credenciales MySQL y una `APP_KEY` nueva. Verifica que `storage/` y `bootstrap/cache/` sean escribibles por PHP; ejecuta migraciones, seeders, el enlace de almacenamiento y el build de Vite durante el despliegue. Mantén copias de seguridad de la base y de `storage/app/public`.

## Pendiente antes de publicar

- Configurar MySQL en el entorno de despliegue y validar allí las migraciones, los datos iniciales y las rutas.
- Sustituir teléfono, correo, dirección y tiempo de entrega de ejemplo.
- Confirmar valores, referencias comerciales, fichas de seguridad/técnicas y fotos de cada producto.
- Revisar aviso y política de tratamiento de datos para el formulario.
- Configurar SMTP/notificaciones si se quiere alertar al equipo al llegar una cotización.
- Carrito y pasarela Wompi quedan fuera de esta primera versión.
