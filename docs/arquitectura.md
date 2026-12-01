
# Arquitectura del sistema Finders

## 1. Introducción

La aplicación Finders utiliza una arquitectura cliente-servidor que separa la presentación de la información, el procesamiento de las solicitudes y el almacenamiento de los datos.

## 2. Componentes principales

### Frontend

Contiene las interfaces utilizadas por los alumnos, docentes y administradores. Está desarrollado con HTML, CSS, JavaScript y páginas PHP.

### Backend

Procesa las solicitudes, administra las sesiones, aplica las reglas del sistema y realiza las consultas necesarias a Supabase.

### Base de datos

Supabase utiliza PostgreSQL para almacenar la información de usuarios, categorías, objetos, reclamaciones e historial.

### Almacenamiento

Supabase Storage permite almacenar las fotografías asociadas a los objetos publicados.

## 3. Flujo general de comunicación

1. El usuario interactúa con una interfaz del frontend.
2. La solicitud llega al backend.
3. El backend procesa la operación y se comunica con Supabase cuando necesita consultar o modificar información.
4. Supabase devuelve el resultado de la operación.
5. El backend prepara la respuesta para la interfaz.
6. El frontend presenta la información al usuario.

## 4. Representación general

```mermaid
flowchart TD
    A[Usuario: Alumno, Docente o Administrador]
    B[Frontend: HTML, CSS, JavaScript y PHP]
    C[Backend: PHP]
    D[Supabase: API REST]
    E[PostgreSQL]
    F[Supabase Storage]

    A --> B
    B --> C
    C --> D
    D --> E
    D --> F
    E --> D
    F --> D
    D --> C
    C --> B
    B --> A
```

## 5. Consideraciones

La comunicación entre los componentes permite mantener separadas las responsabilidades de presentación, procesamiento y almacenamiento, facilitando el mantenimiento y la evolución del sistema.
