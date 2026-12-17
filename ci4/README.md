# BlizzCMS 3.0 — migración a CodeIgniter 4

Este directorio contiene la migración gradual a CodeIgniter 4. La aplicación CI3 original permanece en la raíz del repositorio y **no se ha reemplazado ni eliminado**. El destino de la migración es integrar el resultado en `main` únicamente después de completar las funciones y validar la instalación.

## Requisitos del entorno CI4

- PHP 8.2 o superior.
- Extensiones PHP: `gmp`, `intl`, `mbstring`, `mysqli` y `pdo_mysql`.
- MySQL/MariaDB para la base CMS y la base `auth` del emulador.
- Composer.

## Puesta en marcha de esta rama

1. Entra en `ci4/`.
2. Copia `.env.example` como `.env`.
3. Configura `app.baseURL`, la conexión `database.default.*` y la conexión `database.auth.*`.
4. Ajusta `app.emulator` a `trinity`, `azeroth`, `cmangos`, `mangos` o `trinity_sha`; revisa también `app.expansion`.
5. Ejecuta `composer install`.
6. Ejecuta `php spark migrate` contra una base de datos de pruebas primero.
7. Configura el servidor web para que el document root sea `ci4/public`.

No copies credenciales del emulador al repositorio. El archivo `.env` es local y no debe publicarse.

## Bloques migrados en esta rama

- Arranque de CodeIgniter 4.7.7, configuración base, rutas explícitas y conexión de base CMS + auth.
- Inicio: noticias recientes, slides y estado TCP de los reinos.
- Noticias: listado y lectura de artículos.
- Cuentas: login, logout, registro, recuperación y restablecimiento de contraseña.
- Integración de autenticación con las cuentas del emulador, incluidos los hashes SRP6 de Trinity/AzerothCore.
- Seguridad básica: bloqueo por intentos de login, cambios de correo y contraseña.
- Perfil de usuario: nombre público e idioma.
- Tienda inicial: catálogo, carrito, solicitudes de pedido y tablas de productos/pedidos.
- Administración inicial: dashboard con permisos y gestión de catálogo/revisión de pedidos.

## Límites conocidos — todavía no es una migración completa

- La tienda no ejecuta entrega automática al personaje. Los pedidos quedan pendientes/revisables; no se descuentan DP/VP mientras no exista una integración de entrega comprobada.
- No se han portado todavía comentarios de noticias, páginas CMS, instalador, armería, rankings, gestión completa de personajes, ni el acceso a bases characters/world por reino.
- Faltan los módulos administrativos completos: apariencia, idiomas, menús, slides, settings, usuarios, roles, sanciones, logs, módulos y actualizador.
- Falta la confirmación de registro por correo. La sesión remember ya se restaura con rotación de token y comprobación de sanciones.
- Las vistas CI4 actuales son funcionales de migración y todavía no reproducen todo el tema/assets originales.
- La compatibilidad de cada emulador y esquema SQL debe validarse contra una copia de las bases de datos reales antes del cambio de producción.

## Validación automática

GitHub Actions ha pasado en el commit `44fdb050627ab9a14d4f77db6316b4d3de72afa7`: Composer validation, instalación de dependencias, análisis sintáctico PHP y arranque/listado de rutas CI4. Los cambios posteriores también se vuelven a validar en cada push. La validación de arranque no equivale a una prueba de integración con las bases de datos ni demuestra que el CMS completo esté listo para producción.

## Política de migración

No se debe fusionar esta rama en `main` ni cambiar el document root de producción hasta que los módulos requeridos estén portados, las migraciones de base estén probadas en una copia y las pruebas de login, registro, permisos, tienda, realms y administración pasen.
