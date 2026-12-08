# Seguridad de Data Forge

## Límites de confianza

Las rutas de datos verifican autenticación y propiedad registrada. La cuenta MySQL de gestión se reserva para migraciones, DDL, CRUD y aprovisionamiento. La consola SQL abre una conexión distinta que recibe únicamente `SELECT` sobre el esquema seleccionado. El usuario de lectura se crea al usar por primera vez esa base y su contraseña se deriva de `APP_KEY`. El navegador nunca recibe la credencial.

El motor establece la sesión en solo lectura y aplica `MAX_EXECUTION_TIME` a las consultas compatibles. PDO deshabilita las sentencias múltiples y la carga de archivos locales. El filtro de la consola acepta lecturas y un conjunto acotado de comandos de metadatos. El tamaño total visible y el número de filas están limitados por la aplicación.

## Despliegue

- Usa una instancia MySQL dedicada. La cuenta de gestión necesita crear esquemas y cuentas de lectura, y delegar `SELECT`. Mantén MySQL y Redis en una red privada. El inicializador de Compose enumera los permisos. [Permisos de instalación](docker/mysql-init/01-privileges.sh)
- Configura una `APP_KEY` aleatoria de 64 caracteres hexadecimales. Guárdala con los secretos del despliegue. Al rotarla se crean nuevos lectores con otro prefijo derivado. Revoca las cuentas `omn_ro_` antiguas desde tu procedimiento de gestión de MySQL, después de verificar cuáles dejaron de usarse.
- Usa HTTPS, configura `APP_URL` con ese esquema, establece `APP_ENV=production` y deja `APP_DEBUG=false`. Declara los proxies que controlas en `TRUSTED_PROXIES` y configúralos para que añadan el salto recibido a la derecha de `X-Forwarded-For`. Los despliegues compartidos deben usar almacenamiento de límites común y proteger el alta de usuarios a nivel de red o proxy.
- Los formularios que modifican datos usan CSRF por acción. La baja de cuenta vuelve a comprobar la contraseña y conserva los esquemas físicos para que el operador pueda gestionar su retención.
- Las consultas recientes se guardan por cuenta. Aparecen en el editor sin incluir la sentencia en la URL. Evita introducir secretos como literales. Las exportaciones CSV neutralizan celdas de texto que la hoja de cálculo podría interpretar como fórmulas. Para conservar los valores exactos usa el volcado SQL.
- Conserva copias verificadas de MySQL y de los archivos de usuario. El procedimiento de recuperación debe incluir los esquemas de datos además del esquema de control.

## Reportar un problema

Usa el canal privado de reporte de seguridad de GitHub si está habilitado. Comparte la versión y los componentes afectados sin incluir datos, credenciales ni registros de producción. [Seguridad del repositorio](https://github.com/JuanCarlosBarronLopez/DataForge/security)
