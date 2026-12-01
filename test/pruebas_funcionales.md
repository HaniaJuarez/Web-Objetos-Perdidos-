
# Pruebas funcionales de Finders

## 1. Objetivo

Documentar las pruebas funcionales realizadas para verificar el comportamiento de los principales módulos de la aplicación Finders.


## 2. Casos de prueba

A continuación, se presentan los casos de prueba definidos para evaluar las principales funcionalidades de la aplicación Finders.

| ID | Prueba | Resultado esperado | Resultado optenido |
|---|---|---|---|
| PF-01 | Registro de usuario | Cuenta creada correctamente. | Se creo la cuenta. |
| PF-02 | Inicio y cierre de sesión | Acceso autorizado y finaliza correctamente. | Se inicio y se cerró la sesión. |
| PF-03 | Reportar objeto perdido y encontrado | Registro guardado. | Se crearon ambos registros. |
| PF-04 | Carga de fotografías | Imagen visible en el reporte. | La imagen se guardo. |
| PF-05 | Buscar objeto | Reportes filtrados correctamente. | Se recupero la búsqueda. |
| PF-06 | Identificar coincidencia | Mostrar posibles coincidencias. | Se mostraron las coincidencias de los objetos. |
| PF-07 | Enviar reclamación | Ticket generado. | Se envió la reclamación al docente |
| PF-08 | Validación docente | Reclamación aprobada o rechazada. | Se aprobó o rechazo la solicitud. |
| PF-09 | Registrar entrega | Objeto marcado como recuperado. | Se registro la entrega del objeto. |
| PF-10 | Acceso administrativo | Acceso restringido al administrador. | Solo el administrador puede entrar al panel. |



## 3. Evidencias

En este apartado se presentan las evidencias gráficas obtenidas durante la ejecución de las pruebas funcionales de Finders. Las capturas permiten comprobar el comportamiento de los diferentes módulos y las operaciones realizadas por los perfiles de alumno, docente y administrador.

### PF-01. Registro de usuario

Se muestra el formulario de registro y el resultado obtenido después de crear una cuenta en la plataforma.

![Evidencia del registro de usuario](evidencias/PF-01-registro.jpg)

**Figura 1.** Registro de usuario en Finders.

### PF-02. Inicio de sesión

Se presenta el acceso a la plataforma mediante las credenciales del usuario.

![Evidencia del inicio de sesión](evidencias/PF-02-login.jpg)

**Figura 2.** Inicio de sesión en Finders.

### PF-03. Registro de objetos

Se muestra el formulario utilizado para publicar un objeto perdido o encontrado.

![Evidencia del registro de objetos](evidencias/PF-03-objetos.jpg)

**Figura 3.** Registro de objetos en la plataforma.

### PF-04. Carga de fotografías

Se presenta la fotografía almacenada y visualizada mediante Supabase Storage.

![Evidencia de carga de fotografías](evidencias/PF-04-fotografia.png)

**Figura 4.** Almacenamiento y visualización de fotografías.

### PF-05. Búsqueda de objetos

Se muestra el funcionamiento de la búsqueda de objetos publicados.

![Evidencia de búsqueda](evidencias/PF-05-busqueda.jpg)

**Figura 5.** Búsqueda de objetos.

### PF-06. Coincidencias

Se presenta la visualización de posibles coincidencias entre objetos perdidos y encontrados.

![Evidencia de coincidencias](evidencias/PF-06-coincidencias.jpg)

**Figura 6.** Sugerencias de coincidencias.

### PF-07. Reclamación

Se muestra el envío de una reclamación y la generación del ticket correspondiente.

![Evidencia de reclamación](evidencias/PF-07-reclamacion.jpg)

**Figura 7.** Registro de reclamación.

### PF-08. Validación docente

Se presenta la revisión de una reclamación desde el perfil docente.

![Evidencia de validación docente](evidencias/PF-08-validacion.jpg)

**Figura 8.** Validación de reclamaciones.

### PF-09. Entrega de objeto

Se muestra el registro de entrega y la actualización del estado del objeto.

![Evidencia de entrega](evidencias/PF-09-entrega.jpg)

**Figura 9.** Registro de entrega de un objeto.

### PF-10. Acceso administrativo

Se presenta el panel de administración y sus funciones principales.

![Evidencia del panel administrativo](evidencias/PF-10-administrador.jpg)

**Figura 10.** Panel administrativo de Finders.



## 4. Resultados

A partir de las pruebas funcionales realizadas, se evaluó el comportamiento de los principales módulos de la aplicación Finders.

Las pruebas permitieron verificar los procesos de registro e inicio de sesión, publicación de objetos, almacenamiento de fotografías, búsqueda, sugerencias de coincidencias, gestión de reclamaciones y validación de entregas.

Asimismo, se comprobó el funcionamiento de los perfiles de usuario y la actualización del estado de los objetos durante su seguimiento.

Los resultados individuales de cada prueba se presentan en la tabla de casos de prueba y se complementan con las evidencias gráficas incluidas en este documento.

Las incidencias detectadas durante la evaluación fueron atendidas mediante los ajustes correspondientes, de acuerdo con las pruebas que efectivamente se realizaron.


## 5. Conclusión

Las pruebas funcionales permiten evaluar el comportamiento de Finders y comprobar que sus principales módulos respondan de acuerdo con los requisitos establecidos.
