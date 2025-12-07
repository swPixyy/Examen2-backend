### Documentación del Proyecto 
## Descripción
Este proyecto es un sistema de gestión de contactos con autenticación de usuarios. Incluye:

Registro y login de usuarios.

Dashboard protegido para visualizar contactos.

Funcionalidad para marcar mensajes como leídos.

Cierre de sesión seguro.

Protección contra ataques XSS y acceso directo a archivos sensibles.


## Requisitos
PHP 8+ con Apache (XAMPP recomendado).

MySQL/MariaDB como base de datos.

Extensión PDO habilitada en PHP.

Configuración de Apache con AllowOverride All para que funcione .htaccess.


## Estructura de carpetas
project-root/
├── public/
│   ├── login.html
│   ├── registro.html
│   ├── dashboard.html
│   ├──index.html
│   └── assets/
│       └── js/
│           ├── login.js
│           ├──registro.js
│           ├──contact.js
│           └── dashboard.js
├── api/
│   ├── login.php
│   ├── registro.php
│   ├── contacto.php
│   ├── contactos.php
│   ├── contacto_marcar_leido.php
│   └── logout.php
├── config/
│   ├── db.php
│   └── helpers.php
└── .htaccess


## Configuración de la base de datos
Crear una base de datos "backend2test".

Importar el archivo .sql con el esquema y datos de prueba.


# Tablas creadas:
usuarios: id, correo, password_hash, creado_en.

contactos: id, nombre, correo, asunto, mensaje, tipo_consulta, leido, creado_en.



## Configuración de seguridad (.htaccess)
RewriteEngine On

# Bloquear acceso directo desde navegador a PHP en api/ y config/
RewriteCond %{THE_REQUEST} ^[A-Z]{3,}\s/+api/.*\.php\sHTTP
RewriteRule ^api/.*\.php$ - [F]

RewriteCond %{THE_REQUEST} ^[A-Z]{3,}\s/+config/.*\.php\sHTTP
RewriteRule ^config/.*\.php$ - [F]

# Permitir acceso a HTML, CSS, JS, imágenes
<FilesMatch "\.(html|css|js|png|jpg|jpeg|gif|svg|webp)$">
  Require all granted
</FilesMatch>


## Endpoints principales
Login: POST api/login.php

Parámetros: correo, password

Respuesta: { success: true | false, message }

Registro: POST api/registro.php

Parámetros: correo, password

Respuesta: { success: true | false, message }

Contactos (protegido): GET api/contactos.php

Respuesta: { success: true, data: [...] }

Los datos se escapan con htmlspecialchars para prevenir XSS.

Marcar leído: POST api/contacto_marcar_leido.php

Parámetros: id

Respuesta: { success: true | false, message }

Logout: POST api/logout.php

Respuesta: { success: true }


## Prácticas aplicadas
Sesiones seguras: Se requiere sesión activa para acceder al dashboard y contactos.

Protección XSS: Todos los campos se escapan antes de mostrarse en el frontend.

Acceso restringido: Solo public/ es accesible desde el navegador.

Contraseñas seguras: Se almacenan con password_hash() y se validan con password_verify().

Consultas seguras: Uso de PDO con sentencias preparadas para evitar SQL Injection.

## Checklist de pruebas
Login válido → redirige al dashboard.

Login inválido → muestra error.

Dashboard con sesión → carga contactos.

Dashboard sin sesión → devuelve “No autorizado”.

Marcar leído → actualiza estado en la tabla.

XSS → se muestra como texto plano, no ejecuta código.

Logout → destruye sesión y bloquea acceso al dashboard.

Acceso directo a api/*.php o config/*.php → 403 Forbidden.

Archivos en public/ → accesibles normalmente.







