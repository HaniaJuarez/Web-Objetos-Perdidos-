
# Documentación técnica de Finders

## 1. Descripción general

Finders es una aplicación web desarrollada con una arquitectura cliente-servidor. Su finalidad es gestionar el registro y seguimiento de objetos perdidos y encontrados.

## 2. Tecnologías

- HTML5: estructura de las interfaces.
- CSS3: diseño visual y adaptación de las páginas.
- JavaScript: interacciones del usuario y consultas dinámicas.
- PHP: procesamiento de solicitudes y lógica del servidor.
- PostgreSQL: almacenamiento de la información.
- Supabase: administración de la base de datos y servicios de almacenamiento.

## 3. Frontend

El directorio `frontend/` contiene las interfaces que utiliza el sistema.

Incluye páginas PHP y HTML, hojas de estilo CSS, archivos JavaScript e imágenes.

## 4. Backend

El directorio `backend/` contiene los procesos del servidor, la autenticación, las consultas y las operaciones relacionadas con los objetos, usuarios y reclamaciones.

La comunicación con Supabase se realiza mediante solicitudes HTTP a la API REST.

## 5. Base de datos

El directorio `database/` contiene los recursos de documentación y scripts relacionados con la estructura de datos.

La base de datos utilizada por la aplicación está administrada mediante Supabase y utiliza PostgreSQL.

Entre las tablas principales se encuentran:

- usuarios
- categorias
- objetos
- reclamaciones
- historial_objetos

## 6. Almacenamiento de imágenes

Las fotografías de los objetos se almacenan mediante Supabase Storage. La aplicación utiliza las referencias correspondientes para mostrar las imágenes en las interfaces.

## 7. Gestión de estados

Los objetos pueden pasar por diferentes estados durante su seguimiento.

Los cambios se registran en el historial de movimientos para mantener la trazabilidad de las acciones realizadas.

## 8. Seguridad

El sistema utiliza sesiones para controlar el acceso de los usuarios y validar los permisos de acuerdo con sus roles.

La conexión con Supabase debe configurarse mediante credenciales protegidas. Las claves privadas no deben incluirse en el repositorio público.
