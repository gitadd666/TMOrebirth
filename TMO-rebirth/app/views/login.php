<?php
session_start();
require_once __DIR__ . '/../../config/conexionDB.php';

$errors = [];
$correo = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $correo = trim($_POST['correo'] ?? '');
    $contrasenia = $_POST['contrasenia'] ?? '';

    if ($correo === '') {
        $errors[] = 'El correo electronico es obligatorio.';
    } elseif (!filter_var($correo, FILTER_VALIDATE_EMAIL)) {
        $errors[] = 'El correo electronico no tiene un formato valido.';
    }

    if ($contrasenia === '') {
        $errors[] = 'La contrasenia es obligatoria.';
    }

    if (empty($errors)) {
        $sql = 'SELECT TOP 1 idUsuario, nombre, correo, contrasenia FROM dbo.Usuario WHERE correo = ?';
        $stmt = sqlsrv_query($conn, $sql, [$correo]);

        if ($stmt === false) {
            $errors[] = 'No se pudo validar el usuario.';
        } else {
            $usuario = sqlsrv_fetch_array($stmt, SQLSRV_FETCH_ASSOC);

            if (!$usuario) {
                $errors[] = 'El correo o la contrasenia son incorrectos.';
            } else {
                $contraseniaGuardada = (string) $usuario['contrasenia'];
                $contraseniaValida = password_verify($contrasenia, $contraseniaGuardada);

                // Permite iniciar sesion con usuarios antiguos que aun tienen contrasenia en texto plano.
                if (!$contraseniaValida && hash_equals($contraseniaGuardada, $contrasenia)) {
                    $contraseniaValida = true;
                }

                if (!$contraseniaValida) {
                    $errors[] = 'El correo o la contrasenia son incorrectos.';
                } else {
                    $_SESSION['usuario_id'] = $usuario['idUsuario'];
                    $_SESSION['usuario_nombre'] = $usuario['nombre'];
                    $_SESSION['usuario_correo'] = $usuario['correo'];

                    header('Location: /TMO-rebirth/app/views/home.php');
                    exit;
                }
            }
        }
    }
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Login - TMO Rebirth</title>

    <link rel="stylesheet" href="/TMO-rebirth/public/css/base.css">
    <link rel="stylesheet" href="/TMO-rebirth/public/css/home.css">
    <link rel="stylesheet" href="/TMO-rebirth/public/css/login.css">
</head>
<body>

<header>
    <div class="container">
        <h1 class="logo">
            <img src="/TMO-rebirth/public/images/logos/logo.png" alt="Logo">
            TMO Rebirth
        </h1>
    </div>
</header>

<main class="login-page">
    <section class="login-layout container">
        <div class="login-intro">
            <span class="login-kicker">Acceso de usuario</span>
            <h2>Iniciar sesion</h2>
            <p>Entra con tu correo y contrasenia para acceder a las funciones de usuario del sitio.</p>
        </div>

        <section class="login-card">
            <?php if (!empty($errors)): ?>
                <div class="form-message form-message-error">
                    <?php foreach ($errors as $error): ?>
                        <p><?php echo htmlspecialchars($error, ENT_QUOTES, 'UTF-8'); ?></p>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>

            <form class="login-form" method="POST" action="/TMO-rebirth/app/views/login.php" novalidate>
                <div class="form-field">
                    <label for="correo">Correo electronico</label>
                    <input
                        type="email"
                        id="correo"
                        name="correo"
                        maxlength="150"
                        value="<?php echo htmlspecialchars($correo, ENT_QUOTES, 'UTF-8'); ?>"
                        required
                    >
                </div>

                <div class="form-field">
                    <label for="contrasenia">Contrasenia</label>
                    <input
                        type="password"
                        id="contrasenia"
                        name="contrasenia"
                        maxlength="255"
                        required
                    >
                </div>

                <button type="submit">Entrar</button>
            </form>

            <p class="login-link">
                &iquest;No tienes cuenta?
                <a href="/TMO-rebirth/app/views/register.php">Registrate aqui</a>
            </p>

            <p class="login-back">
                <a href="/TMO-rebirth/app/views/home.php">Volver al inicio</a>
            </p>
        </section>
    </section>
</main>

</body>
</html>
