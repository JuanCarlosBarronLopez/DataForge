# Arquitectura de Data Forge

```mermaid
flowchart LR
    A[Navegador] --> B[PHP 8.6 y Apache]
    B --> C[Middleware y controladores]
    C --> D[Servicios de gestión]
    C --> E[Consola de lectura]
    D --> F[MySQL con cuenta de gestión]
    E --> G[MySQL con SELECT sobre el esquema]
    D --> H[Auditoría y panel SSE]
    C --> I[Plantillas PHP]
```

## Componentes

- `public/index.php` recibe las solicitudes. `config/routes.php` declara autenticación y CSRF por ruta.
- `src/Service/` contiene los flujos de cuenta, estructura, registros, exportación y consultas.
- `src/Repository/` persiste cuentas, propiedad, actividad e historial de consultas. El registro de propiedad determina qué esquemas ve cada usuario.
- `src/Database/ScopedReader.php` abre una cuenta derivada de la base y de `APP_KEY`. Si aún no existe, la cuenta de gestión la aprovisiona y concede `SELECT` sobre el esquema exacto. Las consultas del navegador se ejecutan después en la nueva conexión.
- `templates/` y `public/assets/` componen la interfaz. Los estilos, las imágenes y el JavaScript se sirven desde el mismo origen.

## Actualizar una instalación

1. Respalda el esquema de control, los esquemas de usuario y el almacenamiento de avatares. Haz una restauración de prueba.
2. Conserva el nombre de proyecto de Compose, el volumen MySQL y los valores de `DB_USER`, `DB_PASS` y `SYSTEM_DB`. Los identificadores internos existentes facilitan esa continuidad.
3. Genera y conserva `APP_KEY`. Si reutilizas un volumen MySQL, su inicializador de permisos no se ejecutará de nuevo. Aplica a la cuenta existente los permisos de [01-privileges.sh](../docker/mysql-init/01-privileges.sh) como administrador del servidor, tras comprobar que es una instancia dedicada. Retira los privilegios adicionales de una instalación anterior después de verificar los requisitos.
4. Para migrar de MySQL 8.4 a 9.7, valida la actualización sobre una copia con las herramientas del fabricante. Puedes mantener temporalmente la rama 8.4 mediante `MYSQL_IMAGE=mysql:8.4.13.1`. [Rutas de actualización de MySQL](https://dev.mysql.com/doc/refman/9.7/en/upgrade-paths.html)
5. Ejecuta `docker compose up -d --build`. Revisa `docker compose logs app` y comprueba el acceso, los listados y una consulta de lectura.

Las cuentas de lectura derivadas permanecen en MySQL hasta que el operador las revoca. Cuando se retira un esquema o se rota `APP_KEY`, incluye esas cuentas en la limpieza administrativa.

[Configuración inicial](../README.md) · [Política de seguridad](../SECURITY.md)
