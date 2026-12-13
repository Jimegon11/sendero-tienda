# Sendero

Tienda de demostración en español con Laravel 13, Blade, SQLite y Filament 5.

## Puesta en marcha

Requiere PHP 8.3 o superior con las extensiones `intl`, `zip` y `pdo_sqlite`, además de Composer.

```sh
composer setup
php artisan shop:admin
php artisan serve
```

Ejecuta `composer setup` al instalar el proyecto por primera vez. Para aplicar cambios de esquema a una instalación existente, ejecuta `php artisan migrate`.

- Tienda en `http://127.0.0.1:8000/`. El catálogo de demostración incluye ocho productos.
- Administración en `http://127.0.0.1:8000/admin`. Usa el correo y la contraseña que introdujiste en `shop:admin`.
- Pruebas con `php artisan test`. Usan una base SQLite en memoria.

## Compra de demostración

Regístrate, abre un producto, añádelo al carrito y confirma el pedido. La confirmación descuenta stock y guarda el nombre y precio de cada producto en el pedido. La compra es simulada y el estado de envío se cambia manualmente desde Filament.

## Analíticas y errores

El embudo de Filament cuenta pares únicos de visitante y producto. El recorrido empieza con la impresión en catálogo, continúa con la apertura de ficha, el alta y la visualización en carrito, y termina con la revisión de compra y el pedido confirmado. Una impresión representa una ficha incluida en la página de resultados que sirvió la aplicación. El identificador de visitante se mantiene durante la sesión, incluido el paso de invitado a usuario autenticado.

En **Eventos** se pueden consultar las claves, filtrar por evento y producto y ver el pedido asociado. El buscador registra si hubo búsqueda junto con los filtros y el número de resultados. La tabla **Errores** muestra el tipo de excepción, ruta, método y estado HTTP de los fallos de servidor. Laravel guarda los detalles de diagnóstico en su log.
