$(document).ready(function () {
    cargarResumen();
});

// Pide al servidor las cantidades de productos (consultas SQL) y llena las tarjetas
function cargarResumen() {
    $.getJSON("../../controller/dashboard.php?op=resumen", function (resp) {

        if (resp.status !== "ok") {
            mostrarAlerta("danger", resp.msg);
            return;
        }

        var activos = parseInt(resp.activos, 10);
        var inactivos = parseInt(resp.inactivos, 10);
        var total = parseInt(resp.total, 10);

        // Tarjetas
        $("#cardActivos").text(activos);
        $("#cardInactivos").text(inactivos);
        $("#cardTotal").text(total);

        // Gráfico circular
        var pctActivos = total > 0 ? Math.round((activos / total) * 100) : 0;
        var pctInactivos = total > 0 ? 100 - pctActivos : 0;

        $("#graficoTotal").text(total);
        $("#leyendaActivos").text(activos);
        $("#leyendaInactivos").text(inactivos);
        $("#pctActivos").text(total > 0 ? "(" + pctActivos + "%)" : "");
        $("#pctInactivos").text(total > 0 ? "(" + pctInactivos + "%)" : "");

        if (total > 0) {
            $("#grafico_productos").css(
                "background",
                "conic-gradient(#23BF08 0% " + pctActivos + "%, #dc3545 " + pctActivos + "% 100%)"
            );
        }

    }).fail(function () {
        // El error 401 (sesión vencida) lo maneja app.js; aquí solo otros errores
        $("#cardActivos, #cardInactivos, #cardTotal").text("Error");
    });
}
