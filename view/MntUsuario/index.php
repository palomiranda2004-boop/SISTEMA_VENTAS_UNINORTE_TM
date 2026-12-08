
<?php
session_start();
if (!isset($_SESSION["usu_id"])) {
    header("Location: ../../login.php");
    exit;
}
$nombreUsuario = $_SESSION["usu_nom"] ?? "Administrador";
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Usuarios | Sistema de Ventas</title>

    <link rel="stylesheet" href="../../public/css/bracket.css">

    <style>
        body {
            background: #f4f7f5 !important;
            font-family: "Segoe UI", "Trebuchet MS", sans-serif !important;
            color: #293b33 !important;
            font-size: 15px;
        }

        h1, h2, h3, h4, h5, h6 {
            font-family: "Palatino Linotype", Georgia, serif !important;
            color: #244638;
            font-weight: 600;
        }

        .br-logo,
        .br-sideleft {
            background: #193c30 !important;
        }

        .br-logo a {
            color: #fff !important;
            font-size: 21px;
            font-weight: 700;
            letter-spacing: 1.5px;
        }

        .sidebar-label {
            color: #a9c5b5 !important;
            font-size: 11px;
            letter-spacing: 1.5px;
        }

        .br-sideleft .br-menu-link {
            color: #e2eee7 !important;
            transition: all .2s ease;
        }

        .br-sideleft .br-menu-link:hover,
        .br-sideleft .br-menu-link.active {
            background: #2b5945 !important;
            color: #fff !important;
        }

        .br-sideleft .menu-item-icon {
            color: #a8d2b8 !important;
        }

        .br-header {
            background: #fff !important;
            border-bottom: 1px solid #e5ece7;
        }

        .br-header-right {
            color: #315342;
            font-weight: 600;
        }

        .br-mainpanel {
            background: #f4f7f5 !important;
        }

        .br-pagetitle {
            padding-bottom: 22px;
        }

        .br-pagetitle i {
            color: #397b5c !important;
        }

        .br-pagetitle h4 {
            color: #244638 !important;
            font-size: 25px;
        }

        .br-pagetitle p {
            color: #687b70 !important;
            font-size: 14px;
        }

        .user-card {
            background: #fff;
            border: 1px solid #e4ece6;
            border-radius: 12px;
            box-shadow: 0 4px 15px rgba(31,65,46,.05);
            overflow: hidden;
        }

        .user-card .card-header {
            background: #fff;
            border-bottom: 1px solid #e8eee9;
            padding: 20px 24px;
        }

        .user-card .card-header h5 {
            color: #244638;
            font-size: 18px;
        }

        .user-card .card-body {
            padding: 24px;
        }

        .form-group label {
            color: #315342;
            font-weight: 600;
            font-size: 13px;
            margin-bottom: 8px;
        }

        .form-control {
            border: 1px solid #dce7df;
            border-radius: 8px;
            min-height: 42px;
            background: #fbfdfb;
            color: #293b33;
        }

        .form-control:focus {
            border-color: #568a6b;
            box-shadow: 0 0 0 3px rgba(86,138,107,.13);
        }

        .form-control::placeholder {
            color: #9aa79f;
        }

        .text-muted {
            color: #7b8981 !important;
            font-size: 12px;
        }

        .btn {
            border-radius: 7px;
            font-weight: 600;
            padding: 9px 17px;
            transition: all .2s ease;
        }

        .btn-primary {
            background: #193c30 !important;
            border-color: #193c30 !important;
            color: #fff !important;
        }

        .btn-primary:hover {
            background: #2b5945 !important;
            border-color: #2b5945 !important;
        }

        .btn-secondary {
            background: #e9f0eb !important;
            border-color: #dce7df !important;
            color: #315342 !important;
        }

        .btn-secondary:hover {
            background: #dce9df !important;
        }

        .table {
            color: #354b3e;
            margin-bottom: 0;
        }

        .table thead th {
            background: #edf4ef;
            color: #315342;
            border-color: #dfe9e2;
            font-size: 13px;
            font-weight: 700;
            padding: 14px;
        }

        .table td {
            padding: 13px 14px;
            vertical-align: middle;
            border-color: #e6ede8;
        }

        .table-striped tbody tr:nth-of-type(odd) {
            background: #f8fbf9;
        }

        .table tbody tr:hover {
            background: #eef5f0;
        }

        #mensaje {
            font-weight: 600;
        }

        .br-footer {
            background: #fff !important;
            color: #718078 !important;
            border-top: 1px solid #e5ece7;
        }

        @media(max-width:768px) {
            .br-pagetitle h4 {
                font-size: 21px;
            }

            .user-card .card-body {
                padding: 18px;
            }

            .table {
                min-width: 500px;
            }
        }
    </style>
</head>

<body>

<div class="br-logo">
    <a href="../../index.php"><span>[</span> VENTAS <span>]</span></a>
</div>

<div class="br-sideleft">
    <label class="sidebar-label">MENÚ PRINCIPAL</label>

    <ul class="br-sideleft-menu">
        <li class="br-menu-item">
            <a href="../../index.php" class="br-menu-link">
                <i class="menu-item-icon icon ion-ios-home"></i>
                <span class="menu-item-label">Dashboard</span>
            </a>
        </li>

        <li class="br-menu-item">
            <a href="../MntProducto/" class="br-menu-link">
                <i class="menu-item-icon icon ion-ios-cart"></i>
                <span class="menu-item-label">Productos</span>
            </a>
        </li>

        <li class="br-menu-item">
            <a href="index.php" class="br-menu-link active">
                <i class="menu-item-icon icon ion-ios-people"></i>
                <span class="menu-item-label">Usuarios</span>
            </a>
        </li>
    </ul>
</div>

<div class="br-mainpanel">

    <div class="br-header">
        <div class="br-header-left">
            <div class="navicon-left hidden-md-down">
                <a href="#"><i class="icon ion-navicon-round"></i></a>
            </div>
        </div>

        <div class="br-header-right">
            <span>
                Bienvenido, <?php echo htmlspecialchars($nombreUsuario); ?>
                |
                <a href="../../logout.php" style="color:#397b5c;">Cerrar sesión</a>
            </span>
        </div>
    </div>

    <div class="br-pagetitle">
        <i class="icon ion-ios-people"></i>
        <div>
            <h4>Administración de usuarios</h4>
            <p class="mg-b-0">Registro, edición y eliminación de usuarios</p>
        </div>
    </div>

    <div class="br-pagebody">

        <!-- FORMULARIO -->
        <div class="user-card mg-b-20">
            <div class="card-header">
                <h5 class="mg-b-0" id="tituloFormulario">
                    Registrar usuario
                </h5>
            </div>

            <div class="card-body">
                <form id="formUsuario">

                    <input type="hidden" name="usu_id" id="usu_id">

                    <div class="form-group">
                        <label>Nombre completo</label>
                        <input
                            type="text"
                            class="form-control"
                            name="usu_nom"
                            id="usu_nom"
                            maxlength="150"
                            placeholder="Ingresá el nombre completo"
                            required>
                    </div>

                    <div class="form-group">
                        <label>Nombre de usuario</label>
                        <input
                            type="text"
                            class="form-control"
                            name="usu_sesion"
                            id="usu_sesion"
                            maxlength="150"
                            placeholder="Ingresá un nombre de usuario"
                            required>
                    </div>

                    <div class="form-group">
                        <label>Contraseña</label>
                        <input
                            type="password"
                            class="form-control"
                            name="usu_clave"
                            id="usu_clave"
                            minlength="6"
                            placeholder="Mínimo 6 caracteres">

                        <small class="text-muted">
                            Obligatoria al crear. Al editar, dejala vacía si no querés cambiarla.
                        </small>
                    </div>

                    <button type="submit" class="btn btn-primary">
                        Guardar usuario
                    </button>

                    <button type="button" class="btn btn-secondary" id="btnCancelar">
                        Limpiar
                    </button>

                </form>

                <div id="mensaje" class="mg-t-15"></div>
            </div>
        </div>

        <!-- TABLA DE USUARIOS -->
        <div class="user-card mg-t-20">

            <div class="card-header">
                <h5 class="mg-b-0">Usuarios registrados</h5>
            </div>

            <div class="card-body table-responsive">

                <div class="form-group">
                    <input
                        type="text"
                        id="buscarUsuario"
                        class="form-control"
                        placeholder="Buscar por nombre o nombre de usuario...">
                </div>

                <table class="table table-bordered table-striped">
                    <thead>
                        <tr>
                            <th>Nombre completo</th>
                            <th>Usuario</th>
                            <th>Fecha de creación</th>
                            <th>Última modificación</th>
                            <th>Estado</th>
                            <th>Acciones</th>
                        </tr>
                    </thead>

                    <tbody id="tablaUsuarios">
                        <tr>
                            <td colspan="3">Cargando usuarios...</td>
                        </tr>
                    </tbody>
                </table>

            </div>
        </div>

    </div>

    <footer class="br-footer">
        <div>© 2026 - Sistema de Ventas</div>
    </footer>

</div>
<script src="../../public/lib/jquery/jquery.js"></script>
<script src="../../public/lib/popper.js/popper.js"></script>
<script src="../../public/lib/bootstrap/bootstrap.js"></script>
<script src="../../public/lib/jquery-ui/jquery-ui.js"></script>
<script src="../../public/lib/jquery-switchbutton/jquery.switchButton.js"></script>
<script src="../../public/lib/perfect-scrollbar/js/perfect-scrollbar.jquery.js"></script>
<script src="../../public/lib/moment/moment.js"></script>
<script src="../../public/lib/peity/jquery.peity.js"></script>

<script src="../../public/js/bracket.js"></script>
<script src="mntusuario.js"></script>
</body>
</html>
