/*
 * Funciones compartidas por todas las pantallas internas.
 */

// Muestra un mensaje flotante. tipo: success | danger | warning | info
function mostrarAlerta(tipo, mensaje) {
    var $alerta = $('#alertaGlobal');

    $alerta
        .removeClass('alert-success alert-danger alert-warning alert-info')
        .addClass('alert-' + tipo)
        .text(mensaje)
        .stop(true, true)
        .fadeIn(150);

    clearTimeout(window._alertaTimer);
    window._alertaTimer = setTimeout(function () {
        $alerta.fadeOut(300);
    }, 4500);
}

// Si el servidor responde 401 (sesión vencida o cerrada), vuelve al Login
$(document).ajaxError(function (event, xhr) {
    if (xhr.status === 401) {
        var respuesta = xhr.responseJSON;

        if (!respuesta) {
            try { respuesta = JSON.parse(xhr.responseText); } catch (e) { respuesta = null; }
        }

        if (respuesta && respuesta.login) {
            window.location.href = respuesta.login;
        }
    }
});

// Idioma en español para todos los DataTables
var DT_IDIOMA_ES = {
    processing: 'Procesando...',
    lengthMenu: 'Mostrar _MENU_ registros',
    zeroRecords: 'No se encontraron resultados',
    emptyTable: 'Ningún dato disponible en esta tabla',
    info: 'Mostrando un total de _TOTAL_ registros',
    infoEmpty: 'Mostrando un total de 0 registros',
    infoFiltered: '(Filtrado de un total de _MAX_ registros)',
    search: 'Buscar:',
    loadingRecords: 'Cargando...',
    paginate: {
        first: 'Primero',
        last: 'Último',
        next: 'Siguiente',
        previous: 'Anterior'
    }
};
