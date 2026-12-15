# SIGEL v2

Sistema de préstamo de equipos de laboratorio. Proyecto 2 de ISW-613, hecho por Anthony y Stacy.

Usa CodeIgniter 4, CodeIgniter Shield (solo para autenticar), las librerías oficiales de cola y tareas programadas, y MariaDB.

## Requisitos

- PHP 8.2 o superior con las extensiones `intl`, `mbstring`, `mysqli` y `fileinfo`
- MariaDB 10.4 o superior (la de XAMPP sirve)
- Composer y Git

Para revisar las extensiones de PHP:

```bash
php -m
```

**Windows con XAMPP:** si falta `intl`, hay que quitar el `;` a la línea `extension=intl` del `php.ini`.

**Mac:** el PHP de XAMPP no trae `intl`. Se usa el de Homebrew y de XAMPP solo la base de datos.

## Instalación

### 1. Descargar el proyecto e instalar las librerías

```bash
git clone https://github.com/ToniniWnot/SIGEL-v2.git
```

```bash
cd SIGEL-v2
```

```bash
composer install
```

### 2. Crear la base de datos

Con MariaDB encendida, se ejecuta en phpMyAdmin o en la consola de MySQL:

```sql
CREATE DATABASE sigel_v2 CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci;
```

### 3. Configurar el archivo `.env`

Se copia el archivo `env` con el nombre `.env`. En Mac o Linux:

```bash
cp env .env
```

En Windows:

```bash
copy env .env
```

En `.env` se agregan estas líneas, con el usuario y la contraseña de la base de datos propia:

```ini
CI_ENVIRONMENT = development

app.baseURL = 'http://localhost:8080/'
app.indexPage = ''

database.default.hostname = 127.0.0.1
database.default.database = sigel_v2
database.default.username = root
database.default.password =
database.default.DBDriver = MySQLi
database.default.port = 3306
```

### 4. Crear las tablas y cargar los datos de prueba

El `--all` es necesario porque también crea las tablas de Shield y de la cola.

```bash
php spark migrate --all
```

```bash
php spark db:seed DatabaseSeeder
```

### 5. Iniciar el servidor

```bash
php spark serve
```

El sistema queda en <http://localhost:8080>. Si se usa Apache, la raíz del sitio debe ser la carpeta `public/`.

## Usuarios de prueba

| Rol | Correo | Contraseña |
|---|---|---|
| Administrador | `admin@sigel.local` | `Admin123` |
| Operador | `operador@sigel.local` | `Operador123` |

Los profesores (`ana.mora@sigel.local` y `luis.rojas@sigel.local`) no inician sesión: solo se les registran préstamos.

## Qué hace cada rol

| Módulo | Administrador | Operador |
|---|---|---|
| Usuarios, categorías y proveedores | Sí | No |
| Equipos e imágenes | Crear, editar y eliminar | Solo consultar |
| Préstamos y devoluciones | No | Sí |
| Calendario | Sí | Sí |
| Reportes y bitácora | Sí | No |

## Reglas principales

- Un préstamo pasa por solicitado, aprobado, entregado y devuelto. También se puede cancelar antes de entregarlo.
- Al devolver se anota si cada equipo volvió bueno o dañado.
- Un préstamo tiene un máximo de equipos (5). El valor está en la tabla `configuracion`, con la clave `max_equipos_prestamo`.
- Con 3 intentos fallidos la cuenta se bloquea 2 minutos.
- La sesión se cierra tras 30 minutos sin actividad, salvo que se haya marcado «Recordarme».

## Cola y tarea programada

Hay dos cosas que ponen avisos en la cola `avisos`:

- Devolver un equipo dañado (evento `equipo_danado`).
- El comando que revisa los préstamos vencidos.

Como no hay servidor de correo, cada aviso se escribe en `writable/logs/log-AAAA-MM-DD.log`. Se ve con `CI_ENVIRONMENT = development`.

### Trabajador de la cola

En una consola aparte se deja corriendo:

```bash
php spark queue:work avisos
```

Para procesar solo lo pendiente y salir:

```bash
php spark queue:work avisos --stop-when-empty
```

Se usa un solo trabajador, porque MariaDB 10.4 no soporta `SKIP LOCKED` (está en `app/Config/Queue.php`).

### Tarea programada

Todos los días a las 7:00 a. m. se buscan los préstamos entregados cuya fecha final ya pasó. Para probarlo a cualquier hora:

```bash
php spark prestamos:vencidos
```

Con los datos de prueba el préstamo entregado vence dos días después de cargarlos, así que antes de eso el comando responde 0.

Para que corra sola en Mac o Linux, se agrega esta línea con `crontab -e`, cambiando la ruta:

```cron
* * * * * cd /ruta/SIGEL-v2 && php spark tasks:run >> /dev/null 2>&1
```

En Windows se crea una tarea en el Programador de tareas que ejecute `php spark tasks:run` cada minuto, dentro de la carpeta del proyecto.

## Cómo probar un aviso

1. Entrar como operador y abrir Préstamos.
2. En el préstamo entregado, usar la opción de devolver y marcar el equipo como dañado.
3. Ejecutar `php spark queue:work avisos --stop-when-empty`.
4. Abrir el log del día en `writable/logs/` y buscar `AVISO:`.

## Estructura

| Carpeta | Contenido |
|---|---|
| `app/Controllers` | Reciben la petición y deciden qué vista mostrar |
| `app/Services` | Reglas de negocio |
| `app/Models` | Consultas a la base de datos |
| `app/Views` | Pantallas |
| `app/Filters` | Revisión de sesión, rol y registros por página |
| `app/Database` | Migraciones y datos de prueba |
| `app/Commands` y `app/Jobs` | Tarea programada y trabajo de la cola |
| `docs` | Bitácora de decisiones y diagramas |
