<?php
require_once __DIR__ . '/../../config/auth.php';

// Solo usuarios con sesión iniciada
requerir_login();

$titulo = 'Dashboard';
$menu_activo = 'dashboard';
?>
<!DOCTYPE html>
<html lang="es">
  <head>
<?php require_once __DIR__ . '/../MainHeader/index.php'; ?>
    <style>
      /* Gráfico circular sin librerías externas: el degradado se calcula en home.js */
      #grafico_productos { position: relative; width: 170px; height: 170px; border-radius: 50%; background: #e9ecef; }
      #grafico_productos .centro { position: absolute; top: 24px; left: 24px; right: 24px; bottom: 24px; border-radius: 50%; background: #fff; display: flex; flex-direction: column; align-items: center; justify-content: center; }
    </style>
  </head>

  <body>

<?php require_once __DIR__ . '/../MainMenu/index.php'; ?>

    <!-- ########## START: MAIN PANEL ########## -->
    <div class="br-mainpanel">
      <div class="br-pageheader pd-y-15 pd-l-20">
        <nav class="breadcrumb pd-0 mg-0 tx-12">
          <a class="breadcrumb-item" href="index.php">Inicio</a>
          <span class="breadcrumb-item active">Dashboard</span>
        </nav>
      </div><!-- br-pageheader -->

      <div class="pd-x-20 pd-sm-x-30 pd-t-20 pd-sm-t-30">
        <h4 class="tx-gray-800 mg-b-5">Dashboard</h4>
        <p class="mg-b-0">Bienvenido, <strong><?php echo e($_SESSION['usu_nom']); ?></strong>. Este es el resumen general del sistema.</p>
      </div>

      <div class="br-pagebody">

        <!-- Tarjetas informativas: los valores se obtienen de la base de datos (controller/dashboard.php) -->
        <div class="row row-sm">
          <div class="col-sm-6 col-xl-4">
            <div class="bg-success rounded overflow-hidden">
              <div class="pd-25 d-flex align-items-center">
                <i class="ion ion-ios-box-outline tx-60 lh-0 tx-white op-7"></i>
                <div class="mg-l-20">
                  <p class="tx-10 tx-spacing-1 tx-mont tx-medium tx-uppercase tx-white-8 mg-b-10">Productos Activos</p>
                  <p class="tx-24 tx-white tx-lato tx-bold mg-b-2 lh-1" id="cardActivos">-</p>
                </div>
              </div>
            </div>
          </div><!-- col-4 -->

          <div class="col-sm-6 col-xl-4 mg-t-20 mg-sm-t-0">
            <div class="bg-danger rounded overflow-hidden">
              <div class="pd-25 d-flex align-items-center">
                <i class="ion ion-ios-box-outline tx-60 lh-0 tx-white op-7"></i>
                <div class="mg-l-20">
                  <p class="tx-10 tx-spacing-1 tx-mont tx-medium tx-uppercase tx-white-8 mg-b-10">Productos Inactivos</p>
                  <p class="tx-24 tx-white tx-lato tx-bold mg-b-2 lh-1" id="cardInactivos">-</p>
                </div>
              </div>
            </div>
          </div><!-- col-4 -->

          <div class="col-sm-6 col-xl-4 mg-t-20 mg-xl-t-0">
            <div class="bg-primary rounded overflow-hidden">
              <div class="pd-25 d-flex align-items-center">
                <i class="ion ion-ios-pie-outline tx-60 lh-0 tx-white op-7"></i>
                <div class="mg-l-20">
                  <p class="tx-10 tx-spacing-1 tx-mont tx-medium tx-uppercase tx-white-8 mg-b-10">Total de Productos</p>
                  <p class="tx-24 tx-white tx-lato tx-bold mg-b-2 lh-1" id="cardTotal">-</p>
                </div>
              </div>
            </div>
          </div><!-- col-4 -->
        </div><!-- row -->

        <div class="row row-sm mg-t-20">
          <div class="col-lg-7">
            <div class="br-section-wrapper">
              <h6 class="tx-gray-800 tx-uppercase tx-bold tx-14 mg-b-20"><i class="ion ion-ios-pie-outline mg-r-5"></i> Resumen de Productos</h6>
              <div class="d-flex align-items-center flex-wrap">
                <div id="grafico_productos">
                  <div class="centro">
                    <span class="tx-24 tx-bold tx-gray-800" id="graficoTotal">0</span>
                    <span class="tx-12 tx-gray-600">Productos</span>
                  </div>
                </div>
                <div class="mg-l-30 mg-t-10">
                  <p class="mg-b-10"><span class="square-10 bg-success d-inline-block mg-r-5"></span> Activos: <strong id="leyendaActivos">0</strong> <span class="tx-gray-600" id="pctActivos"></span></p>
                  <p class="mg-b-0"><span class="square-10 bg-danger d-inline-block mg-r-5"></span> Inactivos: <strong id="leyendaInactivos">0</strong> <span class="tx-gray-600" id="pctInactivos"></span></p>
                </div>
              </div>
            </div>
          </div><!-- col-7 -->

          <div class="col-lg-5 mg-t-20 mg-lg-t-0">
            <div class="br-section-wrapper">
              <h6 class="tx-gray-800 tx-uppercase tx-bold tx-14 mg-b-20"><i class="ion ion-ios-information-outline mg-r-5"></i> Información del Sistema</h6>
              <p class="mg-b-10"><i class="ion ion-ios-person-outline mg-r-5"></i> <strong>Usuario:</strong> <?php echo e($_SESSION['usu_nom']); ?></p>
              <p class="mg-b-10"><i class="ion ion-ios-calendar-outline mg-r-5"></i> <strong>Fecha:</strong> <?php echo date('d/m/Y'); ?></p>
              <p class="mg-b-0"><i class="ion ion-ios-time-outline mg-r-5"></i> <strong>Hora:</strong> <?php echo date('H:i'); ?> hs</p>
            </div>
          </div><!-- col-5 -->
        </div><!-- row -->

      </div><!-- br-pagebody -->
    </div><!-- br-mainpanel -->
    <!-- ########## END: MAIN PANEL ########## -->

<?php require_once __DIR__ . '/../MainJs/index.php'; ?>
    <script src="home.js"></script>

  </body>
</html>
