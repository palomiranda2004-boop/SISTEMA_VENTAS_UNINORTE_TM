$(document).ready(function () {

    // Envío del formulario de inicio de sesión
    $("#login_form").on("submit", function (e) {
        e.preventDefault();

        var usu_sesion = $.trim($("#usu_sesion").val());
        var usu_clave = $("#usu_clave").val();

        // Validación de campos obligatorios
        if (usu_sesion === "" || usu_clave === "") {
            mostrarError("Ingrese su usuario y su contraseña.");
            return;
        }

        $("#btnLogin").prop("disabled", true).text("Ingresando...");
        ocultarError();

        $.ajax({
            url: "../../controller/login.php?op=login",
            type: "POST",
            data: { usu_sesion: usu_sesion, usu_clave: usu_clave },
            dataType: "json"
        }).done(function (resp) {
            if (resp.status === "ok") {
                window.location.href = resp.redirect;
            } else {
                mostrarError(resp.msg);
                $("#usu_clave").val("").focus();
            }
        }).fail(function (xhr) {
            var resp = xhr.responseJSON;
            mostrarError(resp && resp.msg ? resp.msg : "No se pudo conectar con el servidor.");
        }).always(function () {
            $("#btnLogin").prop("disabled", false).text("Iniciar Sesión");
        });
    });

    // Mostrar / ocultar contraseña
    $("#btnVerClave").on("click", function () {
        var campo = $("#usu_clave");
        var visible = campo.attr("type") === "text";

        campo.attr("type", visible ? "password" : "text");
        $(this).find("i").toggleClass("fa-eye", visible).toggleClass("fa-eye-slash", !visible);
    });

});

function mostrarError(mensaje) {
    $("#alertaLogin").text(mensaje).removeClass("d-none");
}

function ocultarError() {
    $("#alertaLogin").addClass("d-none").text("");
}
