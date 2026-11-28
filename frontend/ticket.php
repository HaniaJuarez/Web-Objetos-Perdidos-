
<?php
require_once '../backend/verificar_sesion.php';
require_once '../backend/config.php';

// Función para mostrar texto de forma segura.
function limpiar($valor) {
    return htmlspecialchars(
        (string)($valor ?? ''),
        ENT_QUOTES,
        'UTF-8'
    );
}

// Variables iniciales.
$ticket = trim($_GET['ticket'] ?? '');
$reclamacion = null;
$error = '';

// Verificar que se haya recibido el ticket.
if ($ticket === '') {
    $error = 'No se especificó ningún código de ticket.';
} else {

    $usuario_id = $_SESSION['usuario_id'] ?? '';

    // Consultar únicamente la reclamación del usuario actual.
    $url = SUPABASE_URL .
        '/rest/v1/reclamaciones?' .
        'ticket=eq.' . rawurlencode($ticket) .
        '&usuario_id=eq.' . rawurlencode((string)$usuario_id) .
        '&select=*';

    $options = [
        'http' => [
            'method' => 'GET',
            'timeout' => 15,
            'ignore_errors' => true,
            'header' =>
                "apikey: " . SUPABASE_KEY . "\r\n" .
                "Authorization: Bearer " . SUPABASE_KEY . "\r\n" .
                "Content-Type: application/json\r\n"
        ]
    ];

    $context = stream_context_create($options);

    $response = @file_get_contents(
        $url,
        false,
        $context
    );

    if ($response === false) {
        $error = 'No fue posible conectar con el servicio. Inténtalo más tarde.';
    } else {
        $reclamaciones = json_decode($response, true);

        if (!is_array($reclamaciones) || empty($reclamaciones)) {
            $error = 'El ticket no existe o no pertenece a tu cuenta.';
        } else {
            $reclamacion = $reclamaciones[0];
        }
    }
}

// Datos para mostrar.
$estado = $reclamacion['estado'] ?? '';
$descripcion = $reclamacion['descripcion'] ?? '';
$codigo = $reclamacion['ticket'] ?? '';
$fecha = $reclamacion['fecha'] ?? '';

$estadoClase = 'estado-pendiente';

if (stripos($estado, 'aprob') !== false) {
    $estadoClase = 'estado-aprobado';
} elseif (
    stripos($estado, 'rechaz') !== false ||
    stripos($estado, 'cancel') !== false
) {
    $estadoClase = 'estado-rechazado';
} elseif (
    stripos($estado, 'cerrad') !== false
) {
    $estadoClase = 'estado-cerrado';
}
?>

<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Ticket de reclamación | Finders</title>

    <!-- Estilos Liquid Glass -->
    <link rel="stylesheet" href="css/ticket.css">
</head>

<body>

    <main class="ticket-page">

        <!-- Encabezado -->
        <header class="ticket-header">
            <a href="index.php" class="logo">
                <span class="logo-icon">F</span>
                <span>Finders</span>
            </a>

            <span class="header-label">
                Seguimiento de reclamación
            </span>
        </header>

        <!-- Contenido principal -->
        <section class="ticket-container">

            <?php if ($error !== ''): ?>

                <!-- Mensaje de error integrado al diseño -->
                <div class="ticket-card error-card">

                    <div class="icon-circle error-icon">
                        !
                    </div>

                    <span class="eyebrow">Finders</span>

                    <h1>No se pudo consultar el ticket</h1>

                    <p class="error-message">
                        <?php echo limpiar($error); ?>
                    </p>

                    <a href="index.php" class="btn-primary">
                        Volver al inicio
                    </a>

                </div>

            <?php else: ?>

                <!-- Ticket -->
                <div class="ticket-card">

                    <div class="ticket-top">

                        <div class="success-icon">
                            ✓
                        </div>

                        <span class="eyebrow">
                            COMPROBANTE DE RECLAMACIÓN
                        </span>

                        <h1>Tu solicitud está registrada</h1>

                        <p class="subtitle">
                            Consulta los datos de tu reclamación
                            y conserva tu código de seguimiento.
                        </p>

                    </div>

                    <div class="ticket-code-box">

                        <span class="field-label">
                            CÓDIGO DE TICKET
                        </span>

                        <div class="ticket-code">
                            <?php echo limpiar($codigo); ?>
                        </div>

                        <button
                            type="button"
                            class="copy-button"
                            onclick="copiarTicket()"
                        >
                            <span id="copyText">Copiar código</span>
                        </button>

                    </div>

                    <div class="ticket-divider"></div>

                    <div class="ticket-details">

                        <div class="detail-item">

                            <span class="field-label">
                                ESTADO DE LA RECLAMACIÓN
                            </span>

                            <span class="status <?php echo limpiar($estadoClase); ?>">
                                <?php echo limpiar($estado ?: 'Sin estado'); ?>
                            </span>

                        </div>

                        <div class="detail-item">

                            <span class="field-label">
                                DESCRIPCIÓN
                            </span>

                            <p class="description">
                                <?php echo limpiar($descripcion ?: 'Sin descripción registrada.'); ?>
                            </p>

                        </div>

                        <?php if ($fecha !== ''): ?>

                            <div class="detail-item">

                                <span class="field-label">
                                    FECHA DE REGISTRO
                                </span>

                                <p class="detail-value">
                                    <?php
                                    $timestamp = strtotime($fecha);

                                    echo $timestamp !== false
                                        ? date('d/m/Y H:i', $timestamp)
                                        : limpiar($fecha);
                                    ?>
                                </p>

                            </div>

                        <?php endif; ?>

                    </div>

                    <div class="ticket-notice">

                        <span class="notice-icon">i</span>

                        <p>
                            Conserva este código y preséntalo al docente
                            encargado para continuar con el proceso
                            de verificación de tu reclamación.
                        </p>

                    </div>

                    <div class="ticket-actions">

                        <a href="index.php" class="btn-primary">
                            Volver al inicio
                        </a>

                        <button
                            type="button"
                            class="btn-secondary"
                            onclick="window.print()"
                        >
                            Imprimir ticket
                        </button>

                    </div>

                </div>

            <?php endif; ?>

            <footer class="ticket-footer">
                Finders · Facultad de Ingeniería en Electrónica y Comunicaciones
            </footer>

        </section>

    </main>

    <script>
        function copiarTicket() {
            const codigo = <?php echo json_encode($codigo); ?>;
            const texto = document.getElementById('copyText');

            if (!codigo) return;

            if (navigator.clipboard && window.isSecureContext) {
                navigator.clipboard.writeText(codigo)
                    .then(() => {
                        texto.textContent = '¡Código copiado!';
                        setTimeout(() => {
                            texto.textContent = 'Copiar código';
                        }, 2000);
                    })
                    .catch(() => {
                        texto.textContent = 'No se pudo copiar';
                    });
            } else {
                const campo = document.createElement('textarea');
                campo.value = codigo;
                document.body.appendChild(campo);
                campo.select();

                try {
                    document.execCommand('copy');
                    texto.textContent = '¡Código copiado!';
                } catch (error) {
                    texto.textContent = 'No se pudo copiar';
                }

                document.body.removeChild(campo);

                setTimeout(() => {
                    texto.textContent = 'Copiar código';
                }, 2000);
            }
        }
    </script>

</body>
</html>
