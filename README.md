# Proyecto CRUD con Autenticación y Carrito de Compras

##  Descripción

Este proyecto es una aplicación web desarrollada en PHP que implementa un sistema completo de usuarios y compras. Incluye autenticación, gestión de productos y un carrito de compras funcional, aplicando operaciones CRUD, manejo de sesiones y buenas prácticas de seguridad.

El sistema garantiza que solo los usuarios registrados puedan iniciar sesión y realizar compras dentro del catálogo, además de proteger el acceso a páginas privadas y asegurar las contraseñas.


##  Funcionalidades

###  Autenticación de Usuarios

* Registro de usuarios en base de datos
* Inicio de sesión validado contra la DB
* Restricción: no se puede iniciar sesión sin estar registrado
* Uso de sesiones (`$_SESSION`) para mantener la autenticación
* 🔒 Contraseñas encriptadas para mayor seguridad

Ejemplo de encriptación:

```php
$passwordHash = password_hash($password, PASSWORD_DEFAULT);
```

Validación en login:

```php
if (password_verify($password, $hashGuardado)) {
}
```

---

###  Protección de Páginas

* Uso de `isset()` para validar sesión activa
* Bloqueo de acceso a páginas privadas sin autenticación
* Redirección automática si el usuario no ha iniciado sesión

Ejemplo:

```php
session_start();

if (!isset($_SESSION['usuario'])) {
    header('Location: login.php');
    exit();
}
```

---

###  Gestión de Usuarios (CRUD)

* Crear usuarios (registro)
* Leer información de usuarios
* Actualizar datos
* Eliminar usuarios

---

###  Catálogo de Productos

* Visualización de productos
* Interfaz simple y clara
* Opción de compra por producto

---

###  Carrito de Compras

* Agregar productos al carrito
* Disminuir cantidad
* Eliminar productos del carrito
* Manejo mediante sesiones

---

###  Restricción de Compra

* Solo usuarios autenticados pueden comprar
* Validación antes de agregar productos

---

##  Tecnologías Utilizadas

* PHP
* MySQL
* HTML / CSS
* Manejo de sesiones (`$_SESSION`)
* Métodos HTTP:

  * `GET`
  * `POST`
  * `DELETE`
  * `INSERT`

---


##  Flujo de Uso

1. El usuario se registra
2. Su contraseña se guarda encriptada
3. Inicia sesión
4. Accede al catálogo de productos
5. Puede gestionar productos (CRUD)
6. Agrega productos al carrito
7. Administra su carrito
8. Realiza la compra (requiere sesión activa)



##  Mejoras Futuras

* Sistema de pagos
* Roles de usuario (admin / cliente)
* Validaciones más avanzadas
* API REST estructurada
* Mejor diseño UI/UX


## ✍️ Autor
juan Jose Velasquez Galvis

Proyecto desarrollado como práctica de programación web enfocada en backend, lógica y seguridad.

