<?php
/*
 * Menú lateral y barra superior comunes a todas las pantallas internas.
 * Variables esperadas: $menu_activo ('dashboard' | 'productos' | 'usuarios')
 */
$menu_activo = isset($menu_activo) ? $menu_activo : '';
$nombre_menu = usuario_logueado() ? $_SESSION['usu_nom'] : 'Invitado';
$en_mantenimiento = in_array($menu_activo, ['productos', 'usuarios'], true);
?>
    <!-- Mensajes flotantes (resultado de las operaciones) -->
    <div id="alertaGlobal" class="alert" role="alert" style="display:none; position:fixed; top:75px; right:20px; z-index:2000; min-width:280px; max-width:90%;"></div>

    <!-- ########## START: LEFT PANEL ########## -->
    <div class="br-logo"><a href="../HOME/index.php"><span>[</span>VENTAS<span>]</span></a></div>

    <div class="br-sideleft overflow-y-auto">
      <label class="sidebar-label pd-x-15 mg-t-20">Navegación</label>
      <div class="br-sideleft-menu">

        <a href="../HOME/index.php" class="br-menu-link <?php echo $menu_activo === 'dashboard' ? 'active' : ''; ?>">
          <div class="br-menu-item">
            <i class="menu-item-icon icon ion-ios-home-outline tx-22"></i>
            <span class="menu-item-label">Dashboard</span>
          </div><!-- menu-item -->
        </a><!-- br-menu-link -->

        <a href="#" class="br-menu-link <?php echo $en_mantenimiento ? 'active show-sub' : ''; ?>">
          <div class="br-menu-item">
            <i class="menu-item-icon icon ion-ios-filing-outline tx-24"></i>
            <span class="menu-item-label">Mantenimientos</span>
            <i class="menu-item-arrow fa fa-angle-down"></i>
          </div><!-- menu-item -->
        </a><!-- br-menu-link -->

        <ul class="br-menu-sub nav flex-column">
          <li class="nav-item"><a href="../MntProducto/index.php" class="nav-link <?php echo $menu_activo === 'productos' ? 'active' : ''; ?>">Productos</a></li>
          <li class="nav-item"><a href="../MntUsuario/index.php" class="nav-link <?php echo $menu_activo === 'usuarios' ? 'active' : ''; ?>">Usuarios</a></li>
        </ul>

        <?php if (usuario_logueado()): ?>
        <a href="../../controller/login.php?op=logout" class="br-menu-link">
          <div class="br-menu-item">
            <i class="menu-item-icon icon ion-power tx-20"></i>
            <span class="menu-item-label">Cerrar sesión</span>
          </div><!-- menu-item -->
        </a><!-- br-menu-link -->
        <?php endif; ?>

      </div><!-- br-sideleft-menu -->

      <label class="sidebar-label pd-x-15 mg-t-25 mg-b-20 tx-info op-9">Sistema Ventas UniNorte</label>
      <br>
    </div><!-- br-sideleft -->
    <!-- ########## END: LEFT PANEL ########## -->

    <!-- ########## START: HEAD PANEL ########## -->
    <div class="br-header">
      <div class="br-header-left">
        <div class="navicon-left hidden-md-down"><a id="btnLeftMenu" href=""><i class="icon ion-navicon-round"></i></a></div>
        <div class="navicon-left hidden-lg-up"><a id="btnLeftMenuMobile" href=""><i class="icon ion-navicon-round"></i></a></div>
      </div><!-- br-header-left -->
      <div class="br-header-right">
        <nav class="nav">
          <div class="dropdown">
            <a href="#" class="nav-link nav-link-profile" data-toggle="dropdown">
              <span class="logged-name hidden-md-down"><?php echo e($nombre_menu); ?></span>
              <i class="fa fa-user-circle tx-28 mg-l-10"></i>
              <span class="square-10 bg-success"></span>
            </a>
            <div class="dropdown-menu dropdown-menu-header wd-200">
              <ul class="list-unstyled user-profile-nav">
                <?php if (usuario_logueado()): ?>
                <li><a href="../../controller/login.php?op=logout"><i class="icon ion-power"></i> Cerrar sesión</a></li>
                <?php else: ?>
                <li><a href="../Login/index.php"><i class="icon ion-ios-person"></i> Iniciar sesión</a></li>
                <?php endif; ?>
              </ul>
            </div><!-- dropdown-menu -->
          </div><!-- dropdown -->
        </nav>
      </div><!-- br-header-right -->
    </div><!-- br-header -->
    <!-- ########## END: HEAD PANEL ########## -->
