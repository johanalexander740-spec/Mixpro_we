# MIXPRO — sitio estático

Este sitio público usa HTML, CSS y JavaScript sin PHP, base de datos, Composer ni proceso de compilación. Se puede servir desde un hosting estático o desde la carpeta pública de cPanel.

## Contenido

- `index.html`: portada, catálogo, fichas HPMC, aplicaciones y contacto.
- `assets/css/app.css`: estilos responsive e Inter.
- `assets/js/site.js`: menú móvil, selección de producto, cotización por WhatsApp y compartir con el navegador.
- `assets/images/`: identidad visual.
- `documentos/fichas-tecnicas/`: fichas DOCX descargables.

El formulario no almacena datos: al enviarlo prepara un mensaje y abre WhatsApp para que la persona lo revise y decida si lo envía. El botón de compartir usa la función nativa del navegador; no se conecta a APIs de redes sociales ni requiere credenciales.

## Publicación en cPanel

La rama `cpanel-static` incluye `.cpanel.yml` para publicar `index.html`, `assets/` y `documentos/` en `/home/mixproqu/public_html/`. El despliegue no elimina archivos existentes como `cgi-bin` o `php.ini`. Mantén el clon Git fuera de `public_html`; no copies `.env`, `vendor`, `node_modules` ni el `index.php` de Laravel.

También se puede subir el contenido de esta carpeta manualmente a una carpeta de prueba dentro de `public_html` y comprobarlo antes de publicarlo en la raíz.

## Crecimiento futuro

- **Comercio electrónico:** el sitio estático puede mostrar catálogo y carrito, pero no debe procesar ni almacenar tarjetas. Para cobrar, conecta un checkout alojado de un proveedor o un backend/API seguro. Las claves secretas nunca deben ir en JavaScript público.
- **Redes sociales:** se puede añadir enlaces a perfiles cuando MIXPRO confirme sus URL oficiales. Las funciones que usen APIs, publicaciones o datos de usuarios deben pasar por integraciones oficiales, con autorización y credenciales del lado del servidor cuando corresponda.
- **Backend:** el frontend queda separado del Laravel existente. Más adelante se puede conectar a una API para inventario, pedidos, pagos o administración sin rehacer la presentación del sitio.

Los cambios frecuentes de texto se editan en `index.html`; el comportamiento del navegador se mantiene en `assets/js/site.js` y la presentación en `assets/css/app.css`.
