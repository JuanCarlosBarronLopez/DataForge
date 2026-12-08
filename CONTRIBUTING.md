# Contribuir a Data Forge

Ejecuta la aplicación con el entorno descrito en el [README](README.md). Para trabajar sin contenedor de aplicación, instala PHP 8.6, Composer 2.11 y las extensiones de `composer.json`. Usa `public/` como raíz web.

Antes de abrir una propuesta, ejecuta:

```sh
composer install
composer lint
composer check:escape
composer analyse
composer test
composer audit --locked
```

Usa MySQL dedicado a pruebas para ejercitar la integración. La suite crea y elimina esquemas. Las variables `DB_ADMIN_USER` y `DB_ADMIN_PASS` permiten usar una cuenta separada de administración. GitHub Actions ejecuta el conjunto de comprobaciones en PHP 8.6 y MySQL 9.7.

Para cambios de interfaz, comprueba teclado y pantallas estrechas en ambos modos de color. Si modificas una operación con efectos sobre datos, documenta el comportamiento y actualiza las pruebas relacionadas. [Arquitectura](docs/ARCHITECTURE.md)
