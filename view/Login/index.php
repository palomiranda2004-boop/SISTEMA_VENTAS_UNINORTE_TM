<?php
require_once __DIR__ . '/../../config/auth.php';

// Si ya inició sesión, va directo al Dashboard
if (usuario_logueado()) {
    header('Location: ../HOME/index.php');
    exit;
}

// No guardar esta pantalla en la caché del navegador
header('Cache-Control: no-store, no-cache, must-revalidate, max-age=0');
header('Pragma: no-cache');
?>
<!DOCTYPE html>
<html lang="es">
  <head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <meta name="description" content="Sistema de Ventas UniNorte">

    <title>Iniciar sesión | SISTEMA VENTAS</title>

    <!-- vendor css -->
    <link href="../../public/lib/font-awesome/css/font-awesome.css" rel="stylesheet">
    <link href="../../public/lib/Ionicons/css/ionicons.css" rel="stylesheet">

    <!-- Bracket CSS -->
    <link rel="stylesheet" href="../../public/css/bracket.css">
  </head>

  <body class="bg-br-primary">

    <div class="d-flex align-items-center justify-content-center ht-100v">

      <div class="wd-300 wd-xs-400 pd-25 pd-xs-40 bg-white rounded shadow-base">

        <div class="signin-logo tx-center tx-28 tx-bold tx-inverse"><span class="tx-normal">[</span> VENTAS <span class="tx-info">UniNorte</span> <span class="tx-normal">]</span></div>
        <div class="tx-center mg-b-40">Sistema de Ventas - Inicio de Sesión</div>

        <div id="alertaLogin" class="alert alert-danger d-none" role="alert"></div>

        <form id="login_form" autocomplete="off">
          <div class="form-group">
            <input type="text" class="form-control" id="usu_sesion" name="usu_sesion" placeholder="Usuario (nombre de sesión)" maxlength="150" autofocus>
          </div><!-- form-group -->

          <div class="form-group">
            <div class="input-group">
              <input type="password" class="form-control" id="usu_clave" name="usu_clave" placeholder="Contraseña" maxlength="255">
              <span class="input-group-btn">
                <button type="button" class="btn btn-secondary" id="btnVerClave" tabindex="-1" title="Mostrar u ocultar contraseña"><i class="fa fa-eye"></i></button>
              </span>
            </div>
          </div><!-- form-group -->

          <button type="submit" id="btnLogin" class="btn btn-info btn-block">Iniciar Sesión</button>
        </form>

      </div><!-- login-wrapper -->
    </div><!-- d-flex -->

    <script src="../../public/lib/jquery/jquery.js"></script>
    <script src="../../public/lib/popper.js/popper.js"></script>
    <script src="../../public/lib/bootstrap/bootstrap.js"></script>
    <script src="login.js"></script>

  </body>
</html>
