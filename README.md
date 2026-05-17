# Sistema de Autenticación y Gestión de Perfil de Usuario

## Descripción

Sistema web desarrollado en PHP y MySQL que permite a los usuarios registrarse, iniciar sesión y gestionar su información personal de forma segura. Aplica conceptos de autenticación, manejo de sesiones y seguridad básica en aplicaciones web.

Funcionalidades principales:

- Registro e inicio de sesión de usuarios.
- Zona privada de perfil accesible solo para usuarios autenticados.
- Actualización de nombre y correo electrónico.
- Cambio de contraseña verificando primero la contraseña actual.
- Cierre de sesión seguro.

---

## Requisitos

- PHP 7.4 o superior
- MySQL 5.7 o superior
- Apache (incluido en XAMPP)

---

## Instalación y prueba local

**1. Instalar XAMPP**
Descarga e instala XAMPP desde `https://www.apachefriends.org/`. Abre el panel de control e inicia **Apache** y **MySQL**.

**2. Copiar el proyecto**
Coloca la carpeta del proyecto en:
```
C:\xampp\htdocs\perfilusuariocontras\
```

**3. Crear la base de datos**
Ingresa a `http://localhost/phpmyadmin`, ve a la pestaña **SQL**, pega el contenido del archivo `sql/database.sql` y haz clic en **Ejecutar**.

**4. Abrir el sistema**
Accede desde el navegador a:
```
http://localhost/perfilusuariocontras/
```
