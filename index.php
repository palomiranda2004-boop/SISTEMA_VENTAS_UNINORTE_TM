<?php

// Punto de entrada: según haya o no sesión iniciada, va al Dashboard o al Login
require_once __DIR__ . '/config/auth.php';

header('Location: ' . base_url() . (usuario_logueado() ? 'view/HOME/index.php' : 'view/Login/index.php'));
exit;

?>
