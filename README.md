# Salon Belleza Laravel

Prototipo funcional desarrollado en Laravel para la gestion de usuarios, servicios y citas de un salon de belleza. El proyecto cubre autenticacion, sesiones, validacion en servidor, roles de usuario, CRUD administrativo y una interfaz responsive basica.

## Funcionalidades implementadas

- Registro, login y logout de usuarios.
- Hash de contrasenas con `bcrypt`/`hashed` de Laravel.
- Validacion del lado servidor en registro, citas y CRUD de servicios.
- Roles de usuario con control de acceso para administradores.
- Visualizacion publica de servicios en la pagina de inicio.
- CRUD completo de servicios para administradores.
- Reserva y cancelacion de citas para clientes autenticados.
- Mensajes de estado para operaciones exitosas y errores.
- Relaciones de base de datos con claves foraneas e integridad referencial.

## Tecnologias utilizadas

- PHP 8.2
- Laravel 12
- Blade
- Eloquent ORM
- MySQL / MariaDB
- Tailwind CSS
- PHPUnit

## Requisitos previos

- PHP 8.2 o superior
- Composer
- Node.js y npm
- MySQL o MariaDB
- XAMPP opcional para entorno local en Windows

## Instalacion

1. Clonar o copiar este proyecto en el directorio del servidor local.
2. Instalar dependencias PHP:

```bash
composer install
```

3. Instalar dependencias frontend si desea trabajar con Vite localmente:

```bash
npm install
```

4. Crear archivo de entorno:

```bash
copy .env.example .env
```

5. Configurar credenciales de base de datos en `.env`.
6. Generar la clave de aplicacion:

```bash
php artisan key:generate
```

7. Ejecutar migraciones y seeders:

```bash
php artisan migrate:fresh --seed
```

8. Compilar assets si desea habilitar Vite:

```bash
npm run build
```

9. Iniciar el servidor:

```bash
php artisan serve
```

## Credenciales de prueba

- Administrador
  - Correo: `admin@salon.com`
  - Contrasena: `Admin12345`

- Cliente
  - Correo: `cliente@salon.com`
  - Contrasena: `Cliente12345`

## Estructura principal del proyecto

- `app/Http/Controllers`: controladores de autenticacion, citas y administracion.
- `app/Models`: modelos Eloquent.
- `app/Http/Middleware/AdminMiddleware.php`: proteccion por rol.
- `database/migrations`: estructura de tablas y relaciones.
- `database/seeders`: datos de prueba.
- `resources/views`: vistas Blade.
- `database/schema_salon_belleza.sql`: script SQL de apoyo para entrega.
- `docs/manual-usuario.pdf`: manual basico de usuario.

## Validacion y seguridad

- Escape automatico de datos en Blade para mitigar XSS basico.
- Proteccion CSRF incluida por Laravel.
- Sesiones en base de datos.
- Contrasenas cifradas.
- Restriccion del panel administrativo mediante middleware.

## Verificacion realizada

- Migraciones ejecutadas correctamente con `php artisan migrate:fresh --seed`.
- Pruebas automatizadas ejecutadas correctamente con `php artisan test`.
- Las vistas principales quedaron funcionales usando Tailwind por CDN, por lo que el prototipo puede ejecutarse aunque Vite no compile en entornos con bloqueo de binarios nativos.

## Nota sobre la base de datos

La aplicacion utiliza las tablas `users`, `servicios`, `citas` y `citas_servicios` en Laravel. Esto cubre la capa de datos pedida en la entrega junto con tablas auxiliares del framework como `sessions`, `jobs` y `password_reset_tokens`.
