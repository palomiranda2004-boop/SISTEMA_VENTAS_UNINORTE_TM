
<?php
session_start();

if (isset($_SESSION["usu_id"])) {
    header("Location: index.php");
    exit;
}

require_once __DIR__ . "/config/conexion.php";

$error = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $sesion = trim($_POST["usu_sesion"] ?? "");
    $clave = $_POST["usu_clave"] ?? "";

    if ($sesion === "" || $clave === "") {
        $error = "Ingresá tu usuario y contraseña.";
    } else {
        try {
            $conexion = new Conectar();
            $db = $conexion->conexion();

            $sql = "SELECT usu_id, usu_nom, usu_sesion, usu_clave
                    FROM tm_usuario
                    WHERE usu_sesion = ? AND est = 1
                    LIMIT 1";

            $stmt = $db->prepare($sql);
            $stmt->execute([$sesion]);
            $usuario = $stmt->fetch(PDO::FETCH_ASSOC);

            if ($usuario && password_verify($clave, $usuario["usu_clave"])) {
                session_regenerate_id(true);

                $_SESSION["usu_id"] = $usuario["usu_id"];
                $_SESSION["usu_nom"] = $usuario["usu_nom"];
                $_SESSION["usu_sesion"] = $usuario["usu_sesion"];

                header("Location: index.php");
                exit;
            } else {
                $error = "Usuario o contraseña incorrectos.";
            }
        } catch (PDOException $e) {
            error_log($e->getMessage());
            $error = "No se pudo conectar con el sistema.";
        }
    }
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Iniciar sesión | Sistema de Ventas</title>

    <link rel="stylesheet" href="public/css/bracket.css">

    <style>
        body {
            background: #f4f7f5 !important;
            font-family: "Segoe UI", "Trebuchet MS", sans-serif !important;
            color: #293b33;
        }

        .login-wrapper {
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 25px;
        }

        .login-box {
            width: 100%;
            max-width: 430px;
            background: #fff;
            padding: 42px 38px;
            border-radius: 16px;
            border: 1px solid #e4ece6;
            box-shadow: 0 12px 35px rgba(31, 65, 46, .09);
        }

        .login-brand {
            text-align: center;
            margin-bottom: 32px;
        }

        .login-brand .brand-icon {
            width: 65px;
            height: 65px;
            margin: 0 auto 18px;
            border-radius: 18px;
            background: #193c30;
            color: #fff;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 29px;
            font-weight: 700;
        }

        .login-brand h3 {
            font-family: "Palatino Linotype", Georgia, serif;
            color: #244638;
            font-size: 25px;
            font-weight: 700;
            margin-bottom: 9px;
        }

        .login-brand p {
            color: #718078;
            font-size: 14px;
            margin: 0;
        }

        .form-group label {
            color: #315342;
            font-weight: 600;
            font-size: 13px;
            margin-bottom: 8px;
        }

        .form-control {
            height: 46px;
            border: 1px solid #dce7df;
            border-radius: 8px;
            padding: 10px 13px;
            color: #293b33;
            background: #fbfdfb;
        }

        .form-control:focus {
            border-color: #568a6b;
            box-shadow: 0 0 0 3px rgba(86, 138, 107, .13);
        }

        .btn-login {
            width: 100%;
            height: 47px;
            background: #193c30;
            border: none;
            border-radius: 8px;
            color: #fff;
            font-weight: 600;
            font-size: 14px;
            letter-spacing: .3px;
            transition: background .2s ease, transform .2s ease;
            margin-top: 10px;
        }

        .btn-login:hover {
            background: #2b5945;
            color: #fff;
            transform: translateY(-2px);
        }

        .login-footer {
            text-align: center;
            color: #89968e;
            font-size: 12px;
            margin-top: 28px;
        }

        .alert {
            border-radius: 8px;
            font-size: 13px;
        }

        @media (max-width: 480px) {
            .login-box {
                padding: 32px 24px;
            }
        }
    </style>
</head>

<body>

<div class="login-wrapper">
    <div class="login-box">

        <div class="login-brand">
            <div class="brand-icon">V</div>
            <h3>SISTEMA DE VENTAS</h3>
            <p>Bienvenida al panel de administración</p>
        </div>

        <?php if ($error !== ""): ?>
            <div class="alert alert-danger">
                <?php echo htmlspecialchars($error); ?>
            </div>
        <?php endif; ?>

        <form method="POST" action="login.php">

            <div class="form-group">
                <label>Nombre de usuario</label>
                <input
                    type="text"
                    name="usu_sesion"
                    class="form-control"
                    placeholder="Ingresá tu usuario"
                    autocomplete="username"
                    required>
            </div>

            <div class="form-group">
                <label>Contraseña</label>
                <input
                    type="password"
                    name="usu_clave"
                    class="form-control"
                    placeholder="Ingresá tu contraseña"
                    autocomplete="current-password"
                    required>
            </div>

            <button type="submit" class="btn btn-login">
                Iniciar sesión
            </button>

        </form>

        <div class="login-footer">
            © 2026 Sistema de Ventas | Todos los derechos reservados
        </div>

    </div>
</div>

</body>
</html>
