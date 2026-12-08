# Data Forge

Consola web multiusuario de **OMNARA S.A.S.** para diseñar y operar bases MySQL. Crea un esquema, construye sus tablas, edita registros y consulta los datos desde el navegador. Cada cuenta administra sus propias bases.

![Panel de Data Forge con bases, métricas y actividad reciente](docs/capturas/panel.png)

[Portada](docs/capturas/portada.png) · [Consola SQL](docs/capturas/consola.png) · [Vista móvil](docs/capturas/movil.png)

## Puesta en marcha

Requiere Docker con Compose v2. Desde este repositorio:

```sh
git clone https://github.com/JuanCarlosBarronLopez/DataForge.git
cd DataForge
docker run --rm --user "$(id -u):$(id -g)" -v "${PWD}:/app" -w /app php:8.6.0-cli-trixie php bin/setup
docker compose up -d --build
```

En PowerShell, omite `--user "$(id -u):$(id -g)"`. Si ya tienes PHP 8.6, puedes ejecutar `php bin/setup` directamente. El asistente genera credenciales aleatorias y conserva cualquier `.env` existente. Abre [http://localhost:8080](http://localhost:8080), crea una cuenta y añade tu primera base. El servidor aplica las migraciones al arrancar.

| Servicio | Imagen o configuración |
| --- | --- |
| Aplicación | PHP 8.6.0 con Apache y PDO MySQL |
| Base de datos | MySQL 9.7.4.1 LTS |
| Rate limiting | Almacenamiento local por defecto. Redis 8.12.1 opcional |
| Desarrollo | Composer 2.11.3, PHPUnit 13.5, PHPStan 2.4, PHP-CS-Fixer 3.95 |

Para usar Redis, configura `RATE_LIMIT_STORAGE=redis` en `.env` y ejecuta `docker compose --profile redis up -d --build`. Compose publica la web únicamente en el equipo local y mantiene MySQL y Redis en la red interna.

## Qué puedes hacer

| Tarea | Flujo |
| --- | --- |
| Bases y tablas | Registra una base, crea tablas con un constructor de columnas y ajusta su estructura. |
| Registros | Busca, ordena, pagina y edita las filas mediante formularios generados desde el esquema. |
| Consola SQL | Ejecuta lecturas, explora los metadatos de tablas y recupera una consulta reciente desde el editor. |
| Exportación | Descarga CSV para una tabla o un archivo SQL con estructura y datos de una base. |
| Actividad | Consulta la bitácora de cambios y las métricas del panel actualizadas mediante SSE. |
| Apariencia | Previsualiza siete paletas y guarda tu preferencia de modo claro u oscuro. |

## Seguridad y operación

La consola verifica la propiedad de la base y ejecuta las consultas con una credencial MySQL que solo tiene `SELECT` sobre el esquema elegido. Tiene un presupuesto de filas y tamaño, y aplica el tiempo máximo del motor. Las operaciones de administración siguen rutas autenticadas con protección CSRF. Eliminar la cuenta exige la contraseña actual.

La instalación necesita un servidor MySQL dedicado a Data Forge. La cuenta de gestión crea y administra esquemas y aprovisiona sus cuentas de lectura. Consulta los permisos y el manejo de `APP_KEY` antes de desplegar. [Política de seguridad](SECURITY.md)

## Desarrollar y actualizar

```sh
composer install
composer check
composer audit --locked
```

Usa un servidor MySQL de pruebas separado y configura `DB_HOST`, `DB_PORT`, `DB_USER`, `DB_PASS` y `SYSTEM_DB` para la suite de integración. Las pruebas crean y eliminan esquemas de prueba. [Guía de contribución](CONTRIBUTING.md)

Si ya tienes una instalación con MySQL 8.4, conserva su configuración, haz una copia de seguridad y prueba la actualización en otra instancia antes de migrar tus datos. Puedes fijar `MYSQL_IMAGE=mysql:8.4.13.1` mientras preparas la migración. La consola nueva requiere `APP_KEY` y los permisos de aprovisionamiento documentados. [Arquitectura y actualización](docs/ARCHITECTURE.md)

Data Forge se distribuye bajo [licencia MIT](LICENSE).
