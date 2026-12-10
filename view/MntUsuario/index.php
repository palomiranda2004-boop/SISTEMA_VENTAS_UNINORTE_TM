<?php
require_once __DIR__ . '/../../config/auth.php';

// Solo usuarios con sesión iniciada.
// Excepción: si todavía no existe ningún usuario, se puede registrar el primero desde aquí.
requerir_login(true);

$titulo = 'Usuarios';
$menu_activo = 'usuarios';
$modo_primer_usuario = !usuario_logueado();
?>
<!DOCTYPE html>
<html lang="es">
  <head>
<?php require_once __DIR__ . '/../MainHeader/index.php'; ?>
  </head>

  <body>

<?php require_once __DIR__ . '/../MainMenu/index.php'; ?>

    <!-- ########## START: MAIN PANEL ########## -->
    <div class="br-mainpanel">
      <div class="br-pageheader pd-y-15 pd-l-20">
        <nav class="breadcrumb pd-0 mg-0 tx-12">
          <a class="breadcrumb-item" href="../HOME/index.php">Mantenimiento</a>
          <span class="breadcrumb-item active">Usuarios</span>
        </nav>
      </div><!-- br-pageheader -->

      <div class="pd-x-20 pd-sm-x-30 pd-t-20 pd-sm-t-30">
        <h4 class="tx-gray-800 mg-b-5">Usuarios</h4>
        <p class="mg-b-0">Registro y administración de los usuarios que pueden ingresar al sistema.</p>
      </div>

      <div class="br-pagebody">

        <?php if ($modo_primer_usuario): ?>
        <div class="alert alert-warning" role="alert">
          Todavía no hay usuarios registrados. Registre el primer usuario con <strong>Nuevo Registro</strong>; luego podrá iniciar sesión con él.
        </div>
        <?php endif; ?>

        <div class="br-section-wrapper">
          <h6 class="tx-gray-800 tx-uppercase tx-bold tx-14 mg-b-10">Mantenimiento de Usuarios</h6>
          <button id="btnNuevo" type="button" class="btn btn-oblong btn-primary mg-b-10"><i class="fa fa-plus mg-r-5"></i> Nuevo Registro</button>

          <div class="table-wrapper">

            <table id="usuario_data" class="table display responsive nowrap">

              <thead>
                <tr>
                  <th class="wd-5p">#</th>
                  <th class="wd-20p">Nombre</th>
                  <th class="wd-15p">Usuario (Sesión)</th>
                  <th class="wd-15p">Fecha de creación</th>
                  <th class="wd-15p">Fecha de modificación</th>
                  <th class="wd-10p">Estado</th>
                  <th class="wd-15p">Acciones</th>
                </tr>
              </thead>

              <tbody>
              </tbody>

            </table>

          </div><!-- table-wrapper -->
        </div><!-- br-section-wrapper -->
      </div><!-- br-pagebody -->

    </div><!-- br-mainpanel -->
    <!-- ########## END: MAIN PANEL ########## -->

<?php require_once __DIR__ . '/modalmantenimiento.php'; ?>

<?php require_once __DIR__ . '/../MainJs/index.php'; ?>
    <script src="mntusuario.js"></script>

  </body>
</html>
