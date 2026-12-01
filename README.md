
# FINDERS - Sistema Web de Objetos Perdidos y Encontrados

## 1. Descripción del proyecto

Finders es una aplicación web desarrollada como parte del Proyecto Integrador de la Licenciatura en Ingeniería en Tecnologías Computacionales de la Universidad Veracruzana.

El sistema tiene como finalidad facilitar la gestión de objetos perdidos y encontrados dentro de la Facultad de Ingeniería en Electrónica y Comunicaciones, mediante una plataforma que permite publicar objetos, consultar reportes, gestionar reclamaciones y dar seguimiento a los artículos que se encuentran bajo resguardo.

La aplicación cuenta con tres tipos de usuarios: alumno, docente y administrador. Cada perfil dispone de funciones específicas de acuerdo con sus responsabilidades dentro del sistema.

## 2. Objetivo general del proyecto

- Desarrollar un sistema web integral para la gestión de objetos perdidos y encontrados en una facultad universitaria, que facilite la consulta de reportes, la identificación de posibles coincidencias y el seguimiento de las reclamaciones y recuperación de los artículos.

## 3. Funcionalidades principales

### Alumno
- Crear una cuenta e iniciar sesión.
- Publicar objetos perdidos o encontrados.
- Agregar fotografías y descripciones de los objetos.
- Consultar y buscar objetos publicados.
- Visualizar posibles coincidencias.
- Enviar reclamaciones de objetos encontrados.
- Consultar el seguimiento de sus solicitudes.

### Docente
- Consultar objetos que se encuentran bajo resguardo.
- Revisar y validar reclamaciones.
- Gestionar la entrega de objetos.
- Actualizar el estado de los artículos.
- Consultar el seguimiento de los objetos.

### Administrador
- Acceder al panel administrativo.
- Gestionar usuarios.
- Supervisar los objetos publicados.
- Revisar reclamaciones.
- Consultar el historial de movimientos.

## 4. Tecnologías utilizadas

| Tecnología | Uso |
|---|---|
| HTML5 | Estructura de las interfaces |
| CSS3 | Diseño y presentación visual |
| JavaScript | Interacciones y funcionalidades del frontend |
| PHP | Procesamiento y lógica del backend |
| PostgreSQL | Sistema de gestión de base de datos |
| Supabase | Servicio de base de datos y almacenamiento |
| Supabase Storage | Almacenamiento de fotografías |
| Git | Control de versiones |
| GitHub | Alojamiento y colaboración del repositorio |
| InfinityFree | Servicio de alojamiento web |

## 5. Requisitos de hardware y software

### Hardware
- Computadora de escritorio o portátil.
- Procesador y memoria suficientes para ejecutar un navegador y un entorno de desarrollo.
- Conexión a Internet.

### Software
- Sistema operativo Windows, Linux o macOS.
- Visual Studio Code.
- PHP 8 o una versión compatible con el proyecto.
- Navegador web actualizado.
- Cuenta y proyecto configurado en Supabase.
- Git para el control de versiones.

## 6. Estructura del repositorio

```text
web-objetos-perdidos/
│
├── backend/
│   └── Archivos PHP del servidor
│
├── database/
│   └── Scripts y documentación de la base de datos
│
├── frontend/
│   ├── css/
│   ├── js/
│   ├── img/
│   └── Archivos PHP y HTML de las interfaces
│
├── docs/
│   ├── manual_usuario.md
│   ├── documentacion_tecnica.md
│   └── arquitectura.md
│
├── tests/
│   └── pruebas_funcionales.md
│
├── .gitignore
├── LICENSE
└── README.md
```

La estructura puede contener otros archivos y subdirectorios propios del funcionamiento de la aplicación.

## 7. Instalación del proyecto

### Paso 1. Descargar el repositorio

Clonar el proyecto desde GitHub mediante una terminal:

```bash
git clone https://github.com/HaniaJuarez/Web-Objetos-Perdidos-.git
```

### Paso 2. Abrir el proyecto

Abrir la carpeta `web-objetos-perdidos` desde Visual Studio Code.

### Paso 3. Configurar PHP

Instalar PHP y verificar que se encuentre disponible desde la terminal:

```bash
php -v
```

### Paso 4. Configurar Supabase

Crear o utilizar un proyecto de Supabase.

Configurar en el archivo de conexión del backend los datos correspondientes al proyecto:

- URL del proyecto de Supabase.
- Clave de acceso correspondiente.
- Configuración necesaria para las consultas a la API REST.

No publicar claves privadas ni credenciales sensibles en el repositorio.

### Paso 5. Configurar la base de datos

Verificar que el proyecto de Supabase cuente con las tablas, relaciones, políticas y demás configuraciones requeridas por Finders.

Consultar los archivos y las instrucciones de la carpeta `database/`.

### Paso 6. Ejecutar el proyecto

Desde una terminal, ubicarse dentro de la carpeta `backend` y ejecutar:

```bash
php -S localhost:8000
```

Después, abrir el navegador y acceder a:

```text
http://localhost:8000/frontend/login.html
```

La dirección y el punto de entrada pueden variar según la configuración del proyecto.

## 8. Configuración del entorno de desarrollo

Se recomienda utilizar Visual Studio Code para editar los archivos del proyecto.

El backend está desarrollado en PHP y se comunica con Supabase mediante solicitudes HTTP a su API REST.

El frontend utiliza HTML, CSS y JavaScript para presentar las interfaces y permitir la interacción de los usuarios.

La base de datos se administra mediante Supabase, por lo que es necesario configurar correctamente la conexión y los permisos de acceso.

## 9. Ejemplo de uso

1. El alumno inicia sesión en Finders.
2. Publica un objeto perdido o encontrado, proporcionando su descripción y fotografía.
3. El sistema permite consultar los objetos publicados y muestra posibles coincidencias.
4. El alumno puede enviar una reclamación cuando identifica un objeto que le pertenece.
5. El docente revisa la solicitud y determina si procede.
6. Cuando se autoriza la entrega, se registra el cambio de estado del objeto.
7. El administrador puede supervisar los registros y movimientos del sistema.

## 10. Documentación adicional

La carpeta `docs/` contiene documentación complementaria del proyecto:

- `manual_usuario.md`: instrucciones para utilizar las funciones de Finders.
- `documentacion_tecnica.md`: descripción de las tecnologías y componentes del sistema.
- `arquitectura.md`: organización y comunicación entre los componentes de la aplicación.

La carpeta `tests/` contiene la documentación de las pruebas funcionales realizadas.

## 11. Control de versiones y colaboración

El proyecto utiliza Git para el control de versiones y GitHub para alojar el repositorio.

Se recomienda trabajar mediante ramas para organizar los cambios y utilizar commits descriptivos para identificar las modificaciones realizadas.

Los cambios que se integren a la rama principal deberán revisarse mediante Pull Requests, cuando corresponda.

## 12. Autores

Proyecto desarrollado por estudiantes de la Licenciatura en Ingeniería en Tecnologías Computacionales de la Universidad Veracruzana.

**Integrantes:**
- Hania Emilia Aguilar Juarez
- Isaac Jair Fajardo Hernandez
- Milan Garcia Maldonado

**Institución:**
Universidad Veracruzana  
Facultad de Ingeniería en Electrónica y Comunicaciones.

## 13. Licencia

Consultar el archivo `LICENSE` para conocer las condiciones de uso y distribución del proyecto.
