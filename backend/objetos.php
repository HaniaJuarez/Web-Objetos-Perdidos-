<?php

// Incluye el archivo encargado de verificar que exista una sesión iniciada
require_once 'verificar_sesion.php';

// Incluye el archivo que contiene la configuración y las constantes de Supabase
require_once 'config.php';

// Comprueba que la solicitud recibida haya sido enviada mediante el método POST
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {

    // Muestra un mensaje cuando la solicitud no utiliza el método POST
    echo "Solicitud no válida.";

    // Detiene la ejecución del programa
    exit;

}


/* =========================
   DATOS DEL FORMULARIO
   ========================= */

// Obtiene el tipo de acción enviado desde el formulario
$accion = $_POST['accion'] ?? '';

// Obtiene el nombre del objeto enviado desde el formulario
$nombre = $_POST['nombre'] ?? '';

// Obtiene el identificador de la categoría seleccionada
$categoria_id = $_POST['categoria_id'] ?? '';

// Obtiene la descripción pública del objeto
$descripcion_publica = $_POST['descripcion_publica'] ?? '';

// Obtiene la descripción privada del objeto
$descripcion_privada = $_POST['descripcion_privada'] ?? '';

// Obtiene el color del objeto
$color = $_POST['color'] ?? '';

// Obtiene la fecha proporcionada en el formulario
$fecha = $_POST['fecha'] ?? '';

// Obtiene la ubicación proporcionada en el formulario
$ubicacion = $_POST['ubicacion'] ?? '';

// Obtiene el nombre o información del responsable
$responsable = $_POST['responsable'] ?? '';

// Obtiene la información relacionada con el lugar de resguardo
$resguardo = $_POST['resguardo'] ?? '';

// Obtiene el identificador del usuario almacenado en la sesión
$usuario_id = $_SESSION['usuario_id'];


/* =========================
   VALIDACIONES
   ========================= */

// Comprueba que la acción recibida sea "perdido" o "encontrado"
if ($accion !== 'perdido' && $accion !== 'encontrado') {

    // Muestra un mensaje cuando el tipo de reporte no es válido
    echo "Tipo de reporte no válido.";

    // Detiene la ejecución del programa
    exit;

}

// Comprueba que los campos obligatorios tengan información
if (

    // Comprueba que el nombre del objeto no esté vacío
    empty($nombre) ||

    // Comprueba que se haya seleccionado una categoría
    empty($categoria_id) ||

    // Comprueba que exista una descripción pública
    empty($descripcion_publica) ||

    // Comprueba que se haya proporcionado una fecha
    empty($fecha)

) {

    // Muestra un mensaje indicando que faltan campos obligatorios
    echo "Completa los campos obligatorios.";

    // Detiene la ejecución del programa
    exit;

}


/* =========================
   ESTADO
   ========================= */

// Comprueba si el reporte corresponde a un objeto perdido
if ($accion === 'perdido') {

    // Establece el estado del objeto como "Perdido"
    $estado = 'Perdido';

} else {

    // Si la acción no es "perdido", establece el estado como "Encontrado"
    $estado = 'Encontrado';

}


/* =========================
   FOTOGRAFÍA
   ========================= */

// Inicializa la variable que almacenará la URL de la imagen
$imagen_url = null;

// Comprueba que se haya enviado una imagen y que no haya ocurrido un error al subirla
if (isset($_FILES['imagen']) && $_FILES['imagen']['error'] === UPLOAD_ERR_OK) {

    // Guarda en $archivo la información del archivo recibido
    $archivo = $_FILES['imagen'];

    // Crea una lista con los tipos de imagen permitidos
    $permitidos = [

        // Permite archivos de imagen JPEG
        'image/jpeg',

        // Permite archivos de imagen PNG
        'image/png',

        // Permite archivos de imagen WebP
        'image/webp'

    ];

    // Comprueba que el tipo de imagen recibida esté dentro de los formatos permitidos
    if (!in_array($archivo['type'], $permitidos)) {

        // Muestra un mensaje indicando que el formato no está permitido
        echo "Formato de imagen no permitido.";

        // Detiene la ejecución del programa
        exit;

    }

    // Comprueba que el tamaño de la imagen no supere los 5 MB
    if ($archivo['size'] > 5 * 1024 * 1024) {

        // Muestra un mensaje indicando que la imagen supera el tamaño permitido
        echo "La imagen no puede superar los 5 MB.";

        // Detiene la ejecución del programa
        exit;

    }

    // Obtiene la extensión del archivo original
    $extension = pathinfo($archivo['name'], PATHINFO_EXTENSION);

    // Genera un nombre único para la imagen y conserva su extensión
    $nombre_archivo = uniqid('objeto_', true) . '.' . $extension;

    // Obtiene el contenido del archivo temporal de la imagen
    $contenido = file_get_contents($archivo['tmp_name']);

    // Construye la URL donde se enviará la imagen dentro de Supabase Storage
    $storage_url =
        SUPABASE_URL .
        '/storage/v1/object/objetos/' .
        $nombre_archivo;

    // Define las opciones necesarias para realizar la petición HTTP a Supabase Storage
    $storage_options = [

        // Define las opciones de comunicación mediante HTTP
        'http' => [

            // Indica que se utilizará el método POST para subir la imagen
            'method' => 'POST',

            // Define las cabeceras que se enviarán junto con la imagen
            'header' =>

                // Envía la clave de Supabase mediante la cabecera apikey
                "apikey: " . SUPABASE_KEY . "\r\n" .

                // Envía la clave de Supabase como autorización Bearer
                "Authorization: Bearer " . SUPABASE_KEY . "\r\n" .

                // Indica el tipo de contenido de la imagen enviada
                "Content-Type: " . $archivo['type'] . "\r\n" .

                // Permite crear o reemplazar un archivo con el mismo nombre
                "x-upsert: true\r\n",

            // Coloca el contenido de la imagen dentro de la petición
            'content' => $contenido,

            // Permite obtener la respuesta aunque el servidor devuelva un error HTTP
            'ignore_errors' => true

        ]

    ];

    // Crea el contexto que contiene las opciones de la petición HTTP
    $storage_context =
        stream_context_create($storage_options);

    // Envía la imagen a Supabase Storage y obtiene la respuesta
    $storage_response =
        file_get_contents(
            $storage_url,
            false,
            $storage_context
        );

    // Comprueba si la subida de la imagen falló
    if ($storage_response === false) {

        // Muestra un mensaje indicando que no se pudo subir la imagen
        echo "No se pudo subir la imagen.";

        // Detiene la ejecución del programa
        exit;

    }

    // Construye la URL pública de la imagen almacenada en Supabase
    $imagen_url =
        SUPABASE_URL .
        '/storage/v1/object/public/objetos/' .
        $nombre_archivo;

}


/* =========================
   DATOS DEL OBJETO
   ========================= */

// Crea un arreglo que contiene toda la información que se guardará del objeto
$datos = [

    // Guarda el nombre del objeto
    'nombre' => $nombre,

    // Guarda la descripción pública del objeto
    'descripcion_publica' => $descripcion_publica,

    // Guarda la descripción privada del objeto
    'descripcion_privada' => $descripcion_privada,

    // Guarda el color del objeto
    'color' => $color,

    // Guarda el estado del objeto, que puede ser Perdido o Encontrado
    'estado' => $estado,

    // Guarda la fecha en que se perdió o encontró el objeto
    'fecha' => $fecha,

    // Guarda la URL de la imagen almacenada en Supabase
    'imagen' => $imagen_url,

    // Guarda el identificador del usuario que realizó el reporte
    'usuario_id' => $usuario_id,

    // Guarda el identificador de la categoría seleccionada
    'categoria_id' => $categoria_id,

    // Guarda la ubicación relacionada con el objeto
    'ubicacion' => $ubicacion,

    // Guarda el responsable relacionado con el objeto
    'responsable' => $responsable,

    // Guarda el lugar donde se encuentra resguardado el objeto
    'resguardo' => $resguardo

];


/* =========================
   GUARDAR EN SUPABASE
   ========================= */

// Construye la URL de la API REST de Supabase para acceder a la tabla objetos
$url = SUPABASE_URL . '/rest/v1/objetos';

// Define las opciones para realizar la petición HTTP a Supabase
$options = [

    // Define las opciones relacionadas con la comunicación HTTP
    'http' => [

        // Indica que se utilizará el método POST para insertar los datos
        'method' => 'POST',

        // Define las cabeceras necesarias para comunicarse con Supabase
        'header' =>

            // Envía la clave de Supabase mediante la cabecera apikey
            "apikey: " . SUPABASE_KEY . "\r\n" .

            // Envía la clave como autorización Bearer
            "Authorization: Bearer " . SUPABASE_KEY . "\r\n" .

            // Indica que los datos enviados estarán en formato JSON
            "Content-Type: application/json\r\n" .

            // Solicita que Supabase devuelva la información del registro creado
            "Prefer: return=representation\r\n",

        // Convierte el arreglo de datos a formato JSON
        'content' => json_encode($datos),

        // Permite recibir la respuesta aunque exista un error HTTP
        'ignore_errors' => true

    ]

];

// Crea el contexto HTTP utilizando las opciones anteriores
$context = stream_context_create($options);

// Envía los datos del objeto a la API de Supabase
$response =
    file_get_contents(
        $url,
        false,
        $context
    );


/* =========================
   RESPUESTA
   ========================= */

// Comprueba si ocurrió un error al intentar conectarse con Supabase
if ($response === false) {

    // Muestra un mensaje indicando que no se pudo establecer la conexión
    echo "Error al conectar con Supabase.";

    // Detiene la ejecución del programa
    exit;

}

// Convierte la respuesta JSON de Supabase en un arreglo de PHP
$resultado = json_decode($response, true);

// Comprueba si la respuesta contiene una propiedad llamada "message"
if (isset($resultado['message'])) {

    // Muestra un mensaje general indicando que ocurrió un error al registrar el objeto
    echo "Error al registrar el objeto.";

    // Inserta un salto de línea HTML
    echo "<br>";

    // Muestra el mensaje de error recibido desde Supabase de forma segura
    echo htmlspecialchars($resultado['message']);

    // Detiene la ejecución del programa
    exit;

}

/* =========================
   REGISTRAR EN EL HISTORIAL
   ========================= */

// Verifica que la respuesta previa de Supabase sea un arreglo válido y contenga el ID del objeto creado.
// Supabase devuelve los registros creados en un arreglo.
if (
    !is_array($resultado) ||
    !isset($resultado[0]['id'])
) {
    // Cancela la ejecución si no es posible recuperar el ID para vincularlo al historial.
    echo "El objeto pudo haberse guardado, pero no se pudo obtener su identificador.";
    exit;
}

// Obtiene el ID del objeto que acaba de registrarse mediante un casteo explícito a entero.
$objeto_id = (int) $resultado[0]['id'];

// Prepara la estructura de datos que define el primer movimiento en el historial.
// Prepara la información del movimiento inicial.
$datos_historial = [
    'objeto_id' => $objeto_id,
    'estado_anterior' => 'No registrado',
    'estado_nuevo' => $estado,
    'usuario_id' => (int) $usuario_id,
    'descripcion' => 'Registro inicial del objeto'
];

// Define la URL del endpoint REST de Supabase para la tabla de historial.
// Dirección de la tabla historial_objetos.
$historial_url =
    SUPABASE_URL . '/rest/v1/historial_objetos';

// Configura las cabeceras HTTP, método y cuerpo JSON para realizar la inserción por POST.
// Configura la petición para guardar el movimiento.
$historial_options = [
    'http' => [
        'method' => 'POST',
        'header' =>
            "apikey: " . SUPABASE_KEY . "\r\n" .
            "Authorization: Bearer " . SUPABASE_KEY . "\r\n" .
            "Content-Type: application/json\r\n" .
            "Prefer: return=representation\r\n",
        'content' => json_encode($datos_historial),
        'ignore_errors' => true,
        'timeout' => 15
    ]
];

// Crea el flujo de contexto para ejecutar la solicitud HTTP con las opciones especificadas.
// Crea un contexto independiente para el historial.
$historial_context =
    stream_context_create($historial_options);

// Ejecuta la petición POST a Supabase para insertar el registro del historial.
// Envía el movimiento a Supabase.
$historial_response = file_get_contents(
    $historial_url,
    false,
    $historial_context
);

// Convierte la respuesta recibida en formato JSON a un arreglo asociativo de PHP.
// Comprueba si Supabase devolvió un error.
$historial_resultado = json_decode(
    $historial_response ?: '',
    true
);

// Comprueba si hubo una falla de red, error de respuesta o si no se generó un ID de historial.
if (
    $historial_response === false ||
    !is_array($historial_resultado) ||
    !isset($historial_resultado[0]['id'])
) {
    // Muestra una notificación al usuario informando que el objeto se creó pero falló el rastreo de historial.
    echo "<h1>Objeto registrado, pero hubo un problema con el historial.</h1>";
    echo "<p>El objeto se guardó, pero no se pudo confirmar el registro de su movimiento inicial.</p>";
    echo '<a href="../frontend/index.php">Volver al inicio</a>';
    exit;
}


/* =========================
   MENSAJE DE ÉXITO
   ========================= */

// Guarda el mensaje temporal en la sesión.
$_SESSION['mensaje_reporte'] = [
    'tipo' => 'exito',
    'titulo' => '¡Reporte registrado!',
    'texto' => 'El objeto se guardó correctamente en Finders.'
];

// Determina a qué formulario debe regresar el usuario.
if ($accion === 'perdido') {
    $destino = '../frontend/perdido.html?registro=exito&tipo=perdido';
} else {
    $destino = '../frontend/encontrado.html?registro=exito&tipo=encontrado';
}

// Redirige al formulario correspondiente.
header('Location: ' . $destino);
exit;

?>
