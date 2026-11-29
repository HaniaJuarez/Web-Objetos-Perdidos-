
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
    const icono = document.getElementById("notificacion-icono");

    const ticketContenedor = document.getElementById("notificacion-ticket");
    const ticketCodigo = document.getElementById("notificacion-ticket-codigo");
    const enlaceTicket = document.getElementById("notificacion-enlace-ticket");

    const botonCerrar = document.getElementById("notificacion-cerrar");
    const botonAccion = document.getElementById("notificacion-accion");

    let temporizador = null;

    function mostrarNotificacion(configuracion) {

        titulo.textContent = configuracion.titulo || "Notificación";
        mensaje.textContent = configuracion.mensaje || "";

        icono.textContent = configuracion.icono || "✓";

        // Oculta los datos del ticket si no existen.
        ticketContenedor.hidden = true;
        enlaceTicket.hidden = true;
        botonAccion.hidden = true;

        // Muestra el ticket cuando se proporciona.
        if (configuracion.ticket) {

            ticketContenedor.hidden = false;

            ticketCodigo.textContent = configuracion.ticket;

            enlaceTicket.href =
                "ticket.php?ticket=" +
                encodeURIComponent(configuracion.ticket);

            enlaceTicket.hidden = false;
        }

        // Configura el botón adicional, si existe.
        if (configuracion.boton) {

            botonAccion.textContent = configuracion.boton.texto;
            botonAccion.href = configuracion.boton.enlace;
            botonAccion.hidden = false;
        }

        overlay.classList.add("activa");
        overlay.setAttribute("aria-hidden", "false");

        // Elimina cualquier temporizador anterior.
        clearTimeout(temporizador);

        // Permite configurar notificaciones que no desaparecen solas.
        if (configuracion.duracion > 0) {

            temporizador = setTimeout(function () {
                cerrarNotificacion();
            }, configuracion.duracion);

        }
    }

    function cerrarNotificacion() {

        overlay.classList.remove("activa");
        overlay.setAttribute("aria-hidden", "true");

        clearTimeout(temporizador);
    }

    // Botón para cerrar la ventana.
    if (botonCerrar) {
        botonCerrar.addEventListener("click", cerrarNotificacion);
    }

    // Permite cerrar al hacer clic fuera del cuadro.
    overlay.addEventListener("click", function (evento) {

        if (evento.target === overlay) {
            cerrarNotificacion();
        }

    });

    // =====================================
    // DETECTAR REGISTRO DE OBJETO
    // =====================================

    const parametros = new URLSearchParams(window.location.search);

    const registro = parametros.get("registro");

    if (registro === "exito") {

        const tipo = parametros.get("tipo");

        let configuracion;

        if (tipo === "perdido") {

            configuracion = {
                titulo: "¡Objeto reportado!",
                mensaje: "Tu reporte de objeto perdido se registró correctamente en Finders.",
                icono: "✓",
                duracion: 4500
            };

        } else if (tipo === "encontrado") {

            configuracion = {
                titulo: "¡Objeto registrado!",
                mensaje: "El reporte del objeto encontrado se guardó correctamente en Finders.",
                icono: "✓",
                duracion: 4500
            };

        }

        if (configuracion) {
            mostrarNotificacion(configuracion);
        }

        // Limpia los parámetros para evitar repetir el mensaje al actualizar.
        parametros.delete("registro");
        parametros.delete("tipo");

        const nuevaURL =
            window.location.pathname +
            (parametros.toString() ? "?" + parametros.toString() : "") +
            window.location.hash;

        window.history.replaceState({}, document.title, nuevaURL);
    }

    // =====================================
    // FUNCIÓN DISPONIBLE PARA OTRAS PÁGINAS
    // =====================================

    window.mostrarNotificacionFinders = mostrarNotificacion;

});
