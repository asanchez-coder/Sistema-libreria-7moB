# Alomer · Juguetería & Librería

Página web del negocio Alomer: tienda con carrito, cuentas de usuario y panel de administración.
Está hecha con HTML, CSS y JavaScript (frontend), PHP (backend: la API) y MySQL (base de datos).

## Cómo instalarlo (XAMPP)

1. Copiar la carpeta `alomer` dentro de `C:\xampp\htdocs-v3` (Apache la muestra en el puerto 8081).
2. Abrir el panel de XAMPP y prender **Apache** y **MySQL**.
3. Entrar a http://localhost/phpmyadmin, ir a **Importar** e importar, en este orden:
   1. `db/jugueteria_libreria.sql` (crea la base y las tablas)
   2. `db/insert.sql` (carga los datos de ejemplo)

   Ojo: el primer archivo borra la base si ya existía.
4. Abrir http://localhost:8081/alomer/

Las cuentas de prueba (un administrador y un usuario) están en un comentario al principio de `db/insert.sql`.

## Direcciones

| Dirección | Página |
|---|---|
| `/alomer/inicio` | Tienda: catálogo, carrito y compra |
| `/alomer/ingresar` | Ingresar con email y contraseña |
| `/alomer/registro` | Crear cuenta |
| `/alomer/perfil` | Mi perfil: mis datos, mis pedidos y cambiar la dirección (se abre tocando tu nombre) |
| `/alomer/admin` | Panel de administración (solo administradores) |

Las direcciones cortas las arma el archivo `.htaccess` (usa mod_rewrite, que XAMPP ya trae prendido).
También bloquea los archivos que no se tienen que poder abrir desde el navegador (`db/`, `backend/conn.php`, `backend/comun.php` y `frontend/includes/`).

## Carpetas

```
alomer/
├── .htaccess            direcciones lindas y archivos bloqueados
├── backend/             la API: un archivo PHP por acción, responde en JSON
│   ├── conn.php         conexión a la base y sesión
│   ├── comun.php        lo que comparten todos: respuestas, errores, permisos y validaciones
│   ├── sesion.php       quién ingresó (lo piden todas las páginas al abrirse)
│   ├── tienda.php       productos a la venta
│   ├── registro.php     crear cuenta
│   ├── login.php        ingresar
│   ├── salir.php        cerrar sesión
│   ├── comprar.php      comprar (la venta queda a nombre de la cuenta)
│   ├── perfil.php       mi perfil: mis datos, mis pedidos y cambiar mi dirección
│   ├── productos.php    ABM de productos (solo admin)
│   ├── clientes.php     ABM de clientes / cuentas (solo admin)
│   └── reportes.php     reportes de ventas y de stock (solo admin)
├── db/
│   ├── jugueteria_libreria.sql   estructura: tablas, PK y FK
│   └── insert.sql                datos de ejemplo y consultas de prueba
├── frontend/
│   ├── inicio.php, ingresar.php, registro.php, perfil.php, admin.php
│   ├── estilos.css
│   ├── includes/        header.php y pie.php (se repiten en todas las páginas)
│   └── scripts/         api.js (el único que habla con el backend), cuenta.js, perfil.js, productos.js, carrito.js, tienda.js, admin.js
├── img/                 fotos de los productos
└── assets/              portadas de Juguetería y Librería
```

## Cuentas y permisos

- Para crear una cuenta se pide DNI, nombre, apellido, email, dirección y contraseña (se guardan en la tabla CLIENTE). La contraseña se guarda hasheada.
- Toda cuenta nueva tiene rol `usuario`: puede comprar y cada compra queda a su nombre.
- El panel solo lo pueden usar las cuentas con rol `admin`. Para hacer administrador a alguien hay que cambiarlo en la base:

```sql
UPDATE CLIENTE SET rol = 'admin' WHERE email = 'nombre@ejemplo.com';
```
