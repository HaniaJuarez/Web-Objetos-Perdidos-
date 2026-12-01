
# Base de datos de Finders

## 1. Descripción

Finders utiliza PostgreSQL mediante el servicio Supabase para almacenar la información necesaria para el funcionamiento de la aplicación.

## 2. Tablas principales

| Tabla | Descripción |
|---|---|
| usuarios | Almacena la información de los usuarios y sus roles |
| categorias | Contiene las categorías de los objetos |
| objetos | Almacena los reportes de objetos perdidos y encontrados |
| reclamaciones | Contiene las solicitudes relacionadas con los objetos |
| historial_objetos | Registra los movimientos y cambios de estado |

### Estructura de las tablas

![Tablas de la base de datos de Finders](img/supabase-tablas.png)

**Figura 1.** Tablas principales de la base de datos en Supabase.

## 3. Almacenamiento de fotografías

Las fotografías de los objetos se gestionan mediante Supabase Storage.

![Almacenamiento de fotografías en Supabase](img/supabase-storage.png)

**Figura 2.** Bucket de almacenamiento de fotografías en Supabase Storage.

## 4. Configuración

Para utilizar la base de datos es necesario contar con un proyecto de Supabase y configurar las credenciales de conexión correspondientes en el backend.

## 5. Seguridad

Las credenciales privadas no deben almacenarse en archivos públicos ni compartirse en el repositorio.

Las tablas y servicios deben contar con las políticas de acceso correspondientes para proteger la información.
