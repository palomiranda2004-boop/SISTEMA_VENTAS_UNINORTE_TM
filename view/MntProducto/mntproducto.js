var tabla;
var idParaEliminar = null;

$(document).ready(function () {

    // Listado de productos activos (los datos vienen de controller/producto.php?op=listar)
    tabla = $('#producto_data').DataTable({

        "processing": true,
        "dom": 'frtip', // f = buscador, r = procesando, t = tabla, i = info, p = paginación

        "ajax": {
            url: '../../controller/producto.php?op=listar',
            type: "get",
            dataType: "json",
            error: function (e) {
                console.log(e.responseText);
            }
        },

        "destroy": true,
        "responsive": true,
        "info": true,
        "pageLength": 10, // Por cada 10 registros hace una paginación

        "order": [[0, "asc"]],

        // El buscador solo mira el nombre del producto (col. 1)
        "columnDefs": [
            { "targets": [0, 2, 3, 4], "searchable": false },
            { "targets": [2, 3, 4], "orderable": false }
        ],

        "language": DT_IDIOMA_ES
    });

    $('#producto_data_filter input').attr('placeholder', 'Ingrese el nombre...');

    // Guardar (registrar o actualizar)
    $("#producto_form").on("submit", function (e) {
        guardaryeditar(e);
    });

    // Confirmación de eliminación
    $("#btnConfirmarEliminar").on("click", function () {
        confirmarEliminar();
    });
});

// Botón "Nuevo Registro"
$(document).on("click", "#btnNuevo", function () {
    $("#mdltitulo").text("Nuevo Registro");
    $("#producto_form")[0].reset();
    $("#prod_id").val("");

    $("#alertaModal").addClass("d-none").text("");
    $("#modalmantenimiento").modal("show");
});

// Botón "Editar" de la tabla: carga los datos del producto en el formulario
function editar(prod_id) {
    $.post("../../controller/producto.php?op=mostrar", { prod_id: prod_id }, function (resp) {

        if (resp.status !== "ok") {
            mostrarAlerta("danger", resp.msg);
            return;
        }

        $("#mdltitulo").text("Editar Producto");
        $("#producto_form")[0].reset();

        $("#prod_id").val(resp.prod_id);
        $("#prod_nom").val(resp.prod_nom);

        $("#alertaModal").addClass("d-none").text("");
        $("#modalmantenimiento").modal("show");

    }, "json").fail(function (xhr) {
        if (xhr.status !== 401) {
            mostrarAlerta("danger", "No se pudo conectar con el servidor.");
        }
    });
}

// Registrar o actualizar
function guardaryeditar(e) {
    e.preventDefault();

    var prod_nom = $.trim($("#prod_nom").val());

    // Validación en el navegador (el servidor vuelve a validar)
    if (prod_nom === "") {
        errorEnModal("Ingrese el nombre del producto.");
        return;
    }

    $("#btnGuardar").prop("disabled", true);

    $.ajax({
        url: "../../controller/producto.php?op=guardaryeditar",
        type: "POST",
        data: $("#producto_form").serialize(),
        dataType: "json"
    }).done(function (resp) {

        if (resp.status === "ok") {
            $("#modalmantenimiento").modal("hide");
            tabla.ajax.reload(null, false); // actualiza el listado
            mostrarAlerta("success", resp.msg);
        } else {
            errorEnModal(resp.msg);
        }

    }).fail(function (xhr) {
        var resp = xhr.responseJSON;
        if (xhr.status !== 401) {
            errorEnModal(resp && resp.msg ? resp.msg : "No se pudo conectar con el servidor.");
        }
    }).always(function () {
        $("#btnGuardar").prop("disabled", false);
    });
}

// Botón "Eliminar" de la tabla: pide confirmación
function eliminar(prod_id) {
    idParaEliminar = prod_id;
    $("#modalconfirmar").modal("show");
}

// El usuario confirmó: eliminación lógica en el servidor
function confirmarEliminar() {
    if (idParaEliminar === null) {
        return;
    }

    $("#btnConfirmarEliminar").prop("disabled", true);

    $.post("../../controller/producto.php?op=eliminar", { prod_id: idParaEliminar }, function (resp) {

        $("#modalconfirmar").modal("hide");

        if (resp.status === "ok") {
            tabla.ajax.reload(null, false); // actualiza el listado
            mostrarAlerta("success", resp.msg);
        } else {
            mostrarAlerta("danger", resp.msg);
        }

    }, "json").fail(function (xhr) {
        $("#modalconfirmar").modal("hide");
        if (xhr.status !== 401) {
            var resp = xhr.responseJSON;
            mostrarAlerta("danger", resp && resp.msg ? resp.msg : "No se pudo conectar con el servidor.");
        }
    }).always(function () {
        idParaEliminar = null;
        $("#btnConfirmarEliminar").prop("disabled", false);
    });
}

// ---------- auxiliares ----------

function errorEnModal(mensaje) {
    $("#alertaModal").text(mensaje).removeClass("d-none");
}
