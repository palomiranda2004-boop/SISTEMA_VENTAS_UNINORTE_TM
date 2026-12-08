
const urlUsuario = "../../controller/usuario.php";

document.addEventListener("DOMContentLoaded", function () {
    cargarUsuarios();

    document.getElementById("buscarUsuario").addEventListener("input", buscarUsuarios);
    document.getElementById("formUsuario").addEventListener("submit", guardarUsuario);
    document.getElementById("btnCancelar").addEventListener("click", limpiarFormulario);
});

async function cargarUsuarios() {
     const tabla = document.getElementById("tablaUsuarios");

    try {
        const respuesta = await fetch(urlUsuario + "?op=listar");
        const datos = await respuesta.json();

        tabla.innerHTML = "";

        if (!datos.aaData || datos.aaData.length === 0) {
            tabla.innerHTML = '<tr><td colspan="6">No hay usuarios registrados.</td></tr>';
            return;
        }

        datos.aaData.forEach(function (fila) {
            const tr = document.createElement("tr");

            // Columnas de texto
            for (let i = 0; i < 4; i++) {
                const td = document.createElement("td");
                td.textContent = fila[i] ?? "";
                tr.appendChild(td);
            }

            // Columna Estado
            const tdEstado = document.createElement("td");
            tdEstado.innerHTML = fila[4] ?? "";
            tr.appendChild(tdEstado);

            // Columna Acciones
            const tdAcciones = document.createElement("td");
            tdAcciones.innerHTML = fila[5] ?? "";
            tr.appendChild(tdAcciones);

            tabla.appendChild(tr);
        });

    } catch (error) {
        console.error(error);
        tabla.innerHTML = '<tr><td colspan="6">Error al cargar usuarios.</td></tr>';
    }
}

async function guardarUsuario(evento) {
    evento.preventDefault();

    const formulario = document.getElementById("formUsuario");
    const datos = new FormData(formulario);

    try {
        const respuesta = await fetch(urlUsuario + "?op=guardaryeditar", {
            method: "POST",
            body: datos
        });

        const resultado = await respuesta.json();
        mostrarMensaje(resultado.message, resultado.success);

        if (resultado.success) {
            limpiarFormulario();
            cargarUsuarios();
        }
    } catch (error) {
        console.error(error);
        mostrarMensaje("No se pudo comunicar con el servidor.", false);
    }
}

async function editar(id) {
    const datos = new FormData();
    datos.append("usu_id", id);

    try {
        const respuesta = await fetch(urlUsuario + "?op=mostrar", {
            method: "POST",
            body: datos
        });

        const usuario = await respuesta.json();

        if (!usuario.usu_id) {
            mostrarMensaje("No se encontró el usuario.", false);
            return;
        }

        document.getElementById("usu_id").value = usuario.usu_id;
        document.getElementById("usu_nom").value = usuario.usu_nom;
        document.getElementById("usu_sesion").value = usuario.usu_sesion;
        document.getElementById("usu_clave").value = "";
        document.getElementById("tituloFormulario").textContent = "Editar usuario";

        window.scrollTo({ top: 0, behavior: "smooth" });
    } catch (error) {
        console.error(error);
        mostrarMensaje("Error al consultar el usuario.", false);
    }
}

async function eliminar(id) {
    if (!confirm("¿Estás segura de eliminar este usuario?")) {
        return;
    }

    const datos = new FormData();
    datos.append("usu_id", id);

    try {
        const respuesta = await fetch(urlUsuario + "?op=eliminar", {
            method: "POST",
            body: datos
        });

        const resultado = await respuesta.json();
        mostrarMensaje(resultado.message, resultado.success);

        if (resultado.success) {
            limpiarFormulario();
            cargarUsuarios();
        }
    } catch (error) {
        console.error(error);
        mostrarMensaje("No se pudo eliminar el usuario.", false);
    }
}

function limpiarFormulario() {
    document.getElementById("formUsuario").reset();
    document.getElementById("usu_id").value = "";
    document.getElementById("tituloFormulario").textContent = "Registrar usuario";
    document.getElementById("mensaje").innerHTML = "";
}

function mostrarMensaje(mensaje, correcto) {
    const elemento = document.getElementById("mensaje");
    elemento.className = correcto
        ? "alert alert-success mg-t-15"
        : "alert alert-danger mg-t-15";
    elemento.textContent = mensaje;
}

function buscarUsuarios() {
    const texto = document.getElementById("buscarUsuario")
        .value.toLowerCase();

    const filas = document.querySelectorAll("#tablaUsuarios tr");

    filas.forEach(function(fila) {
        const contenido = fila.textContent.toLowerCase();

        fila.style.display = contenido.includes(texto)
            ? ""
            : "none";
    });
}
