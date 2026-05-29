# Hotel Arequipa

Proyecto web académico para la gestión y presentación de un hotel boutique en Arequipa. El sistema está construido con PHP, PDO, MySQL/MariaDB, Bootstrap 5, JavaScript Vanilla y Fetch API, sin frameworks como Laravel ni React.

## Características

- Landing page moderna y responsive.
- Login con sesiones PHP.
- Perfil Administrador.
- Perfil Huésped.
- Consumo de APIs PHP conectadas a MySQL en AlwaysData.
- Panel administrativo con clientes, habitaciones, reservas y estadísticas.
- Panel de huésped con habitaciones disponibles, formulario de reserva y listado de reservas.
- Diseño con Bootstrap 5, CSS personalizado y JavaScript puro.

## Tecnologías

- PHP
- MySQL / MariaDB
- PDO
- Bootstrap 5 CDN
- JavaScript Vanilla
- Fetch API
- HTML5
- CSS3

## Estructura

```text
hotel_arequipa/
├── api/
│   ├── conexion.php
│   ├── clientes.php
│   ├── habitaciones.php
│   └── reservas.php
├── auth/
│   ├── login.php
│   ├── logout.php
│   └── validar.php
├── dashboard/
│   ├── admin.php
│   └── huesped.php
├── css/
│   └── styles.css
├── js/
│   └── main.js
├── img/
├── pages/
│   ├── habitaciones.html
│   └── habitaciones.js
├── database.sql
├── index.php
├── .htaccess
└── README.md
```

## APIs públicas usadas

El frontend consume datos reales desde:

- https://carola.alwaysdata.net/clientes.php
- https://carola.alwaysdata.net/habitaciones.php
- https://carola.alwaysdata.net/reservas.php

Además, los archivos locales dentro de `api/` mantienen la conexión por PDO para operaciones propias del proyecto.

## Conexión a base de datos

Archivo:

```text
api/conexion.php
```

Usa PDO con AlwaysData:

```php
$dsn = 'mysql:host=mysql-carola.alwaysdata.net;dbname=carola_hotel_arequipa;charset=utf8mb4';
$usuario = 'carola';
$clave = 'Carola.2026*';
```

## Usuarios de prueba

```text
Administrador
Email: admin@hotelarequipa.com
Password: admin123

Huésped
Email: huesped@hotelarequipa.com
Password: huesped123
```

## Imágenes necesarias

Coloca estas imágenes dentro de la carpeta `img/`:

```text
hero-hotel.jpg
about-courtyard.jpg
cta-terrace.jpg
login-hotel.jpg
gallery-lobby.jpg
gallery-pool.jpg
gallery-restaurant.jpg
gallery-spa.jpg
gallery-terrace.jpg
gallery-suite.jpg
room-simple.jpg
room-double.jpg
room-suite.jpg
room-presidential.jpg
room-default.jpg
```

## Instalación local

1. Copiar el proyecto en la carpeta de XAMPP:

```text
C:\xampp\htdocs\hotel_arequipa
```

2. Iniciar Apache desde XAMPP.

3. Abrir en el navegador:

```text
http://localhost/hotel_arequipa/index.php
```

4. Importar `database.sql` en MySQL/phpMyAdmin si se desea crear la tabla `usuarios` y los datos de ejemplo.

## Base de datos

El archivo `database.sql` incluye:

- Tabla `clientes`
- Tabla `habitaciones`
- Tabla `reservas`
- Tabla `usuarios`
- Inserts de ejemplo

## Perfiles

### Administrador

Puede:

- Ver clientes.
- Ver habitaciones.
- Ver reservas.
- Cambiar estado de habitaciones.
- Ver estadísticas simples.

### Huésped

Puede:

- Ver habitaciones.
- Ver habitaciones disponibles.
- Reservar habitaciones.
- Ver sus reservas.

## Notas

- Proyecto académico sin Laravel ni React.
- Passwords en MD5 por simplicidad académica.
- El diseño usa Bootstrap 5 y CSS personalizado.
- El JavaScript usa `fetch()`, `async/await`, `map()` y `addEventListener()`.
