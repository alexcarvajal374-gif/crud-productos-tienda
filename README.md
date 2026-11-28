# CRUD de Gestión de Productos (PHP y MySQL)

## Datos del proyecto
* **Integrante:** [Jhon Alex Carvajal]
* **Ficha / Grupo:** [3234800]
* **Objetivo:** Desarrollar una aplicación web CRUD para registrar, consultar, buscar, editar y eliminar productos de una tienda utilizando PHP, MySQL, Bootstrap y JavaScript.
* **Descripción:** Aplicación web conectada a MySQL que permite administrar el inventario de productos (nombre, descripción, precio, cantidad disponible y categoría) con validaciones en cliente y servidor, control de identificadores inexistentes y mensajes claros de confirmación o error.

## Requisitos previos
* Servidor local con **PHP** y **MySQL** (por ejemplo, **XAMPP**).
* Gestor de base de datos (**Adminer**, **phpMyAdmin** o consola de MySQL).

## Importar la base de datos
1. Inicia los servicios de **Apache** y **MySQL** en XAMPP.
2. Abre **Adminer** o **phpMyAdmin** en tu navegador.
3. Importa o ejecuta el archivo `database/database.sql` incluido en este repositorio para crear la base de datos `tienda_crud` y la tabla `productos`.

## Configurar la conexión
1. Abre el archivo `config/conexion.php`.
2. Verifica o ajusta los parámetros de conexión según tu entorno local:
   * `$host = '127.0.0.1';`
   * `$db   = 'tienda_crud';`
   * `$user = 'root';`
   * `$pass = '';` (deja sin contraseñas privadas antes de subir cambios al repositorio).

## Ejecutar la aplicación
1. Clona este repositorio o copia la carpeta del proyecto dentro de `htdocs` en XAMPP (por ejemplo: `C:\xampp\htdocs\Trabajo_Crud`).
2. Abre en tu navegador: `http://localhost/Trabajo_Crud/index.php`.