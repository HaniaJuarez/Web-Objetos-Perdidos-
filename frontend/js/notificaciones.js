

/* =========================================
   NOTIFICACIONES LIQUID GLASS - FINDERS
   ========================================= */

document.addEventListener("DOMContentLoaded", function () {

    const overlay = document.getElementById("notificacion-overlay");

    if (!overlay) {
        return;
    }

    const titulo = document.getElementById("notificacion-titulo");
    const mensaje = document.getElementById("notificacion-mensaje");

    let temporizador = null;

    // Muestra la notificación y prepara el regreso a HOME.
    function mostrarNotificacion(configuracion) {

        titulo.textContent = configuracion.titulo;
        mensaje.textContent = configuracion.mensaje;

        // Muestra la ventana emergente.
        overlay.classList.add("activa");
        overlay.setAttribute("aria-hidden", "false");

        // Cancela cualquier temporizador anterior.
        clearTimeout(temporizador);

        // Espera el tiempo configurado.
        temporizador = setTimeout(function () {

            // Inicia el cierre visual de la ventana.
            overlay.classList.remove("activa");
            overlay.setAttribute("aria-hidden", "true");

            // Espera a que termine la animación de cierre.
            setTimeout(function () {

                // Regresa a HOME.
                window.location.href = configuracion.redireccion;

            }, 350);

        }, configuracion.duracion);
    }

    // =====================================
    // DETECTAR REGISTRO DE OBJETO
    // =====================================

    const parametros = new URLSearchParams(window.location.search);

    const registro = parametros.get("registro");
    const tipo = parametros.get("tipo");

    if (registro === "exito") {

        let configuracion = null;

        if (tipo === "perdido") {

            configuracion = {
                titulo: "¡Reporte registrado!",
                mensaje: "Tu reporte de objeto perdido se registró correctamente en Finders.",
                duracion: 4500,
                redireccion: "index.php"
            };

        } else if (tipo === "encontrado") {

            configuracion = {
                titulo: "¡Objeto registrado!",
                mensaje: "El reporte del objeto encontrado se guardó correctamente en Finders.",
                duracion: 4500,
                redireccion: "index.php"
            };

        }

        if (configuracion) {
            mostrarNotificacion(configuracion);
        }

        // Elimina los parámetros para evitar repetir el mensaje.
        parametros.delete("registro");
        parametros.delete("tipo");

        const nuevaURL =
            window.location.pathname +
            (parametros.toString() ? "?" + parametros.toString() : "") +
            window.location.hash;

        window.history.replaceState({}, document.title, nuevaURL);
    }

    // Función disponible para otras páginas de Finders.
    window.mostrarNotificacionFinders = mostrarNotificacion;

});



