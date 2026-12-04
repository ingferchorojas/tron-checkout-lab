# Laboratorio local de TRON Checkout

Tienda de desarrollo con WordPress, WooCommerce y MariaDB. Se publica únicamente en la interfaz local.

- Tienda: http://127.0.0.1:8080/shop/
- Administración: http://127.0.0.1:8080/wp-admin/
- Credenciales de administración: archivo local `acceso-local.txt`.

Desde esta carpeta, `docker compose up -d` inicia la tienda y `docker compose stop` la detiene. Los volúmenes guardan WordPress, los productos y los pedidos. El catálogo ficticio se puede recrear con `seed.php` mediante WP-CLI.

El método «Transferencia de prueba» permite generar pedidos del laboratorio. No se deben enviar fondos.

## Preparar una instalación nueva

1. Con Docker Compose instalado, genera dos contraseñas locales para la base de datos:

   ```bash
   (umask 077; set -o noclobber; printf 'DB_PASSWORD=%s\nDB_ROOT_PASSWORD=%s\n' "$(openssl rand -hex 24)" "$(openssl rand -hex 24)" > .env)
   ```

2. Ejecuta `docker compose up -d` y completa el instalador en http://127.0.0.1:8080/wp-admin/install.php.
3. Instala y activa WooCommerce desde **Plugins → Añadir nuevo**. Guarda los enlaces permanentes con la opción **Nombre de la entrada**.
4. Para cargar el catálogo, descarga WP-CLI desde su repositorio oficial y copia el instalador y el archivo de datos al contenedor:

   ```bash
   curl -fsSL https://raw.githubusercontent.com/wp-cli/builds/gh-pages/phar/wp-cli.phar -o /tmp/tron-checkout-lab-wp-cli.phar
   docker compose cp /tmp/tron-checkout-lab-wp-cli.phar wordpress:/tmp/wp-cli.phar
   docker compose cp seed.php wordpress:/tmp/seed.php
   docker compose exec -T --user www-data wordpress php /tmp/wp-cli.phar eval 'WC_Install::create_pages();'
   docker compose exec -T --user www-data wordpress php /tmp/wp-cli.phar eval-file /tmp/seed.php
   ```

Consulta [ROADMAP.md](ROADMAP.md) para seguir el desarrollo del plugin.
