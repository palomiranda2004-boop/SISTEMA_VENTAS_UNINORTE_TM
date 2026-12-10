var tabla;
var idParaEliminar = null;

$(document).ready(function () {

    // Listado de usuarios activos (los datos vienen de controller/usuario.php?op=listar)
    tabla = $('#usuario_data').DataTable({

        "processing": true,
        "dom": 'frtip', // f = buscador (filtra mientras se escribe), r = procesando, t = tabla, i = info, p = paginación

        "ajax": {
            url: '../../controller/usuario.php?op=listar',
            type: "get",
            dataType: "json",
            error: function (e) {
                console.log(e.responseText);
            }
        },

        "destroy": true,
        "responsive": true,
        "info": true,
        "pageLength": 10,

        "order": [[0, "asc"]],

        // El buscador solo mira Nombre (col. 1) y Usuario/Sesión (col. 2)
        "columnDefs": [
            { "targets": [0, 3, 4, 5, 6], "searchable": false },
            { "targets": [3, 4, 5, 6], "orderable": false }
        ],

        "language": DT_IDIOMA_ES
    });

    $('#usuario_data_filter input').attr('placeholder', 'Ingrese nombre o sesión...');

    // Guardar (registrar o actualizar)
    $("#usuario_form").on("submit", function (e) {
        guardaryeditar(e);
    });

    // Mostrar / ocultar contraseña
    $("#btnVerClave").on("click", function () {
        var campo = $("#usu_clave");
        var visible = campo.attr("type") === "text";

        campo.attr("type", visible ? "password" : "text");
        $(this).find("i").toggleClass("fa-eye", visible).toggleClass("fa-eye-slash", !visible);
    });

    // Confirmación de eliminación
    $("#btnConfirmarEliminar").on("click", function () {
        confirmarEliminar();
    });
});

// Botón "Nuevo Registro"
$(document).on("click", "#btnNuevo", function () {
    $("#mdltitulo").text("Nuevo Registro");
    $("#usuario_form")[0].reset();
    $("#usu_id").val("");

    // Al registrar, la contraseña es obligatoria
    $("#lblClave").html('Contraseña: <span class="tx-danger">*</span>');
    $("#usu_clave").attr("placeholder", "Ingrese la contraseña");

    prepararModal();
    $("#modalmantenimiento").modal("show");
});

// Botón "Editar" de la tabla: carga los datos del usuario en el formulario
function editar(usu_id) {
    $.post("../../controller/usuario.php?op=mostrar", { usu_id: usu_id }, function (resp) {

        if (resp.status !== "ok") {
            mostrarAlerta("danger", resp.msg);
            return;
        }

        $("#mdltitulo").text("Editar Usuario");
        $("#usuario_form")[0].reset();

        $("#usu_id").val(resp.usu_id);
        $("#usu_nom").val(resp.usu_nom);
        $("#usu_sesion").val(resp.usu_sesion);

        // La contraseña guardada nunca se muestra; si se deja vacía, no se cambia
        $("#lblClave").text("Nueva Contraseña:");
        $("#usu_clave").val("").attr("placeholder", "Deje en blanco si no desea cambiar");

        prepararModal();
        $("#modalmantenimiento").modal("show");

    }, "json").fail(errorDeComunicacion);
}

// Registrar o actualizar
function guardaryeditar(e) {
    e.preventDefault();

    var usu_id = $("#usu_id").val();
    var usu_nom = $.trim($("#usu_nom").val());
    var usu_sesion = $.trim($("#usu_sesion").val());
    var usu_clave = $("#usu_clave").val();

    // Validaciones en el navegador (el servidor vuelve a validar)
    if (usu_nom === "" || usu_sesion === "") {
        errorEnModal("Complete los campos obligatorios: nombre y usuario (sesión).");
        return;
    }

    if (usu_id === "" && usu_clave === "") {
        errorEnModal("La contraseña es obligatoria.");
        return;
    }

    $("#btnGuardar").prop("disabled", true);

    $.ajax({
        url: "../../controller/usuario.php?op=guardaryeditar",
        type: "POST",
        data: $("#usuario_form").serialize(),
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
function eliminar(usu_id) {
    idParaEliminar = usu_id;
    $("#modalconfirmar").modal("show");
}

// El usuario confirmó: eliminación lógica en el servidor
function confirmarEliminar() {
    if (idParaEliminar === null) {
        return;
    }

    $("#btnConfirmarEliminar").prop("disabled", true);

    $.post("../../controller/usuario.php?op=eliminar", { usu_id: idParaEliminar }, function (resp) {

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

function prepararModal() {
    $("#alertaModal").addClass("d-none").text("");
    $("#usu_clave").attr("type", "password");
    $("#btnVerClave i").removeClass("fa-eye-slash").addClass("fa-eye");
}

function errorEnModal(mensaje) {
    $("#alertaModal").text(mensaje).removeClass("d-none");
}

function errorDeComunicacion(xhr) {
    if (xhr.status !== 401) {
        mostrarAlerta("danger", "No se pudo conectar con el servidor.");
    }
}
