<?php
require_once __DIR__ . '/../../config/auth.php';

// Solo usuarios con sesión iniciada
requerir_login();

$titulo = 'Productos';
$menu_activo = 'productos';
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
          <span class="breadcrumb-item active">Productos</span>
        </nav>
      </div><!-- br-pageheader -->

      <div class="pd-x-20 pd-sm-x-30 pd-t-20 pd-sm-t-30">
        <h4 class="tx-gray-800 mg-b-5">Productos</h4>
        <p class="mg-b-0">Registro y administración de los productos del sistema de ventas.</p>
      </div>

      <div class="br-pagebody">

        <div class="br-section-wrapper">
          <h6 class="tx-gray-800 tx-uppercase tx-bold tx-14 mg-b-10">Mantenimiento de Productos</h6>
          <button id="btnNuevo" type="button" class="btn btn-oblong btn-primary mg-b-10"><i class="fa fa-plus mg-r-5"></i> Nuevo Registro</button>

          <div class="table-wrapper">

            <table id="producto_data" class="table display responsive nowrap">

              <thead>
                <tr>
                  <th class="wd-5p">#</th>
                  <th class="wd-30p">Nombre Producto</th>
                  <th class="wd-20p">Fecha de creación</th>
                  <th class="wd-20p">Fecha de modificación</th>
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
    <script src="mntproducto.js"></script>

  </body>
</html>
