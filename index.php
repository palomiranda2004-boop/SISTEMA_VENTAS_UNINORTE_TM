
<?php
session_start();

if (!isset($_SESSION["usu_id"])) {
    header("Location: login.php");
    exit;
}
require_once __DIR__ . "/config/conexion.php";

$conexion = new Conectar();
$db = $conexion->conexion();

try {
    $activos = (int) $db->query(
        "SELECT COUNT(*) FROM tm_producto WHERE est = 1"
    )->fetchColumn();

    $inactivos = (int) $db->query(
        "SELECT COUNT(*) FROM tm_producto WHERE est = 0"
    )->fetchColumn();

    $total = $activos + $inactivos;

} catch (PDOException $e) {
    error_log($e->getMessage());
    $activos = 0;
    $inactivos = 0;
    $total = 0;
}


// Por ahora mostramos el dashboard.
// Luego conectaremos esta pantalla con el login.
$nombreUsuario = $_SESSION["usu_nom"] ?? "Administrador";
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Dashboard | Sistema de Ventas</title>

    <link rel="stylesheet" href="public/lib/fontawesome-free/css/all.min.css">
    <link rel="stylesheet" href="public/css/bracket.css">


<style>
/* ===== IDENTIDAD VISUAL VERDE ===== */

body {
    background: #f4f7f5 !important;
    font-family: "Segoe UI", "Trebuchet MS", sans-serif !important;
    color: #293b33 !important;
    font-size: 15px;
}

/* Tipografía elegante para títulos */
h1, h2, h3, h4, h5, h6 {
    font-family: "Palatino Linotype", "Book Antiqua", Georgia, serif !important;
    color: #244638;
    font-weight: 600;
}

/* Logo */
.br-logo {
    background: #193c30 !important;
}

.br-logo a {
    color: #ffffff !important;
    font-size: 21px;
    font-weight: 700;
    letter-spacing: 1.5px;
}

/* Menú lateral */
.br-sideleft {
    background: #193c30 !important;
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
    color: #ffffff !important;
}

.br-sideleft .menu-item-icon {
    color: #a8d2b8 !important;
}

/* Encabezado */
.br-header {
    background: #ffffff !important;
    border-bottom: 1px solid #e5ece7;
}

.br-header-right {
    color: #315342;
    font-weight: 600;
}

/* Fondo principal */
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

/* Tarjetas */
.dashboard-card {
    background: #ffffff;
    border-radius: 12px;
    padding: 24px;
    min-height: 150px;
    border: 1px solid #e4ece6;
    border-left: 5px solid #397b5c;
    box-shadow: 0 4px 15px rgba(31, 65, 46, .06);
    transition: transform .2s ease, box-shadow .2s ease;
}

.dashboard-card:hover {
    transform: translateY(-3px);
    box-shadow: 0 8px 20px rgba(31, 65, 46, .10);
}

.dashboard-card h5 {
    font-family: "Segoe UI", sans-serif !important;
    font-size: 14px;
    color: #687b70;
    font-weight: 600;
    margin-bottom: 14px;
}

.dashboard-card h2 {
    font-family: "Segoe UI", sans-serif !important;
    font-size: 34px;
    font-weight: 700;
    color: #244638;
    margin: 0;
}

.card-active {
    border-left-color: #39845d;
}

.card-inactive {
    border-left-color: #c58c48;
}

.card-total {
    border-left-color: #568a9b;
}

/* Panel de bienvenida */
.welcome-card {
    background: #ffffff;
    border: 1px solid #e4ece6;
    border-radius: 12px;
    box-shadow: 0 4px 15px rgba(31, 65, 46, .05);
}

.welcome-card p {
    color: #687b70;
    font-size: 15px;
    line-height: 1.7;
}

/* Pie */
.br-footer {
    background: #ffffff !important;
    color: #718078 !important;
    border-top: 1px solid #e5ece7;
}

/* Enlaces */
a {
    transition: color .2s ease;
}

@media (max-width: 768px) {
    .dashboard-card {
        margin-bottom: 15px;
    }

    .br-pagetitle h4 {
        font-size: 21px;
    }
}
</style>
</head>

<body>

<div class="br-logo">
    <a href="index.php"><span>[</span> VENTAS <span>]</span></a>
</div>

<div class="br-sideleft">
    <label class="sidebar-label">MENÚ PRINCIPAL</label>

    <ul class="br-sideleft-menu">
        <li class="br-menu-item">
            <a href="index.php" class="br-menu-link active">
                <i class="menu-item-icon icon ion-ios-home"></i>
                <span class="menu-item-label">Dashboard</span>
            </a>
        </li>

        <li class="br-menu-item">
            <a href="view/MntProducto/" class="br-menu-link">
                <i class="menu-item-icon icon ion-ios-cart"></i>
                <span class="menu-item-label">Productos</span>
            </a>
        </li>

        <li class="br-menu-item">
            <a href="view/MntUsuario/" class="br-menu-link">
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
                <a href="logout.php">Cerrar sesión</a>
            </span>
        </div>
    </div>

    <div class="br-pagetitle">
        <i class="icon ion-ios-home"></i>
        <div>
            <h4>Dashboard</h4>
            <p class="mg-b-0">Panel principal del Sistema de Ventas</p>
        </div>
    </div>

    <div class="br-pagebody">
        <div class="row row-sm">

           <!-- Productos activos -->
            <div class="col-sm-6 col-xl-4 mg-b-20">
                <div class="dashboard-card card-active">
                    <h5>Productos activos</h5>
                    <h2>
                    <?php echo $activos; ?>
                    </h2>
                </div>
            </div>

            <!-- Productos inactivos -->
            <div class="col-sm-6 col-xl-4 mg-b-20">
                <div class="dashboard-card card-inactive">
                    <h5>Productos inactivos</h5>
                    <h2>
                    <?php echo $inactivos; ?>
                    </h2>
                </div>
            </div>

         <!-- Total de productos -->
            <div class="col-sm-6 col-xl-4 mg-b-20">
                <div class="dashboard-card card-total">
                    <h5>Total de productos</h5>
                    <h2>
                    <?php echo $total; ?>
                    </h2>
                </div>
            </div>

        </div>

        
        <div class="welcome-card mg-t-20">
            <div class="pd-25">
                <h5>Bienvenida al Sistema de Ventas</h5>
                    <p>
                        Administrá tus productos y usuarios desde un solo lugar.
                        Consultá la información de tu sistema de manera sencilla
                        y organizada.
                   </p>
            </div>
        </div>  

    </div>

    <footer class="br-footer">
        <div>© 2026 - Sistema de Ventas</div>
    </footer>

</div>

<script src="public/lib/jquery/jquery.min.js"></script>
<script src="public/lib/bootstrap/js/bootstrap.bundle.min.js"></script>
<script src="public/js/bracket.js"></script>

</body>
</html>
