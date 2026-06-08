<?php
require_once __DIR__ . '/../../config/conexionDB.php';

$errors = [];
$successMessage = '';

$nombre = '';
$correo = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nombre = trim($_POST['nombre'] ?? '');
    $correo = trim($_POST['correo'] ?? '');
    $contrasenia = $_POST['contrasenia'] ?? '';
    $confirmarContrasenia = $_POST['confirmar_contrasenia'] ?? '';

    if ($nombre === '') {
        $errors[] = 'El nombre de usuario es obligatorio.';
    } elseif (strlen($nombre) > 100) {
        $errors[] = 'El nombre de usuario no puede pasar de 100 caracteres.';
    }

    if ($correo === '') {
        $errors[] = 'El correo electronico es obligatorio.';
    } elseif (!filter_var($correo, FILTER_VALIDATE_EMAIL)) {
        $errors[] = 'El correo electronico no tiene un formato valido.';
    } elseif (strlen($correo) > 150) {
        $errors[] = 'El correo electronico no puede pasar de 150 caracteres.';
    }

    if ($contrasenia === '') {
        $errors[] = 'La contrasenia es obligatoria.';
    } elseif (strlen($contrasenia) < 6) {
        $errors[] = 'La contrasenia debe tener al menos 6 caracteres.';
    }

    if ($confirmarContrasenia === '') {
        $errors[] = 'Debes confirmar la contrasenia.';
    } elseif ($contrasenia !== $confirmarContrasenia) {
        $errors[] = 'Las contrasenias no coinciden.';
    }

    if (empty($errors)) {
        $correoExisteSql = 'SELECT idUsuario FROM dbo.Usuario WHERE correo = ?';
        $correoExisteStmt = sqlsrv_query($conn, $correoExisteSql, [$correo]);

        if ($correoExisteStmt === false) {
            $errors[] = 'No se pudo validar si el correo ya existe.';
        } elseif (sqlsrv_fetch_array($correoExisteStmt, SQLSRV_FETCH_ASSOC)) {
            $errors[] = 'El correo electronico ya esta registrado.';
        }
    }

    if (empty($errors)) {
        $contraseniaHash = password_hash($contrasenia, PASSWORD_DEFAULT);
        $sql = 'EXEC dbo.sp_usuario @op = ?, @idUsuario = ?, @nombre = ?, @correo = ?, @contrasenia = ?';
        $params = [2, 0, $nombre, $correo, $contraseniaHash];
        $stmt = sqlsrv_query($conn, $sql, $params);

        if ($stmt === false) {
            $errors[] = 'No se pudo registrar el usuario.';
        } else {
            $successMessage = 'Registro creado correctamente. Ya puedes iniciar sesion.';
            $nombre = '';
            $correo = '';
        }
    }
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Registro - TMO Rebirth</title>

    <link rel="stylesheet" href="/TMO-rebirth/public/css/base.css">
    <link rel="stylesheet" href="/TMO-rebirth/public/css/home.css">
    <link rel="stylesheet" href="/TMO-rebirth/public/css/register.css">
    <script src="/TMO-rebirth/public/js/register.js" defer></script>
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

<main class="register-page">
    <section class="register-layout container">
        <div class="register-intro">
            <span class="register-kicker">Nueva cuenta</span>
            <h2>Crear cuenta</h2>
            <p>Registra un usuario para poder iniciar sesion y preparar funciones como favoritos, lectura y progreso.</p>
        </div>

        <section class="register-card">
            <?php if (!empty($errors)): ?>
                <div class="form-message form-message-error">
                    <?php foreach ($errors as $error): ?>
                        <p><?php echo htmlspecialchars($error, ENT_QUOTES, 'UTF-8'); ?></p>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>

            <?php if ($successMessage !== ''): ?>
                <div class="form-message form-message-success">
                    <p><?php echo htmlspecialchars($successMessage, ENT_QUOTES, 'UTF-8'); ?></p>
                </div>
            <?php endif; ?>

            <form class="register-form" id="registerForm" method="POST" action="/TMO-rebirth/app/views/register.php" novalidate>
                <div class="form-field">
                    <label for="nombre">Nombre de usuario</label>
                    <input
                        type="text"
                        id="nombre"
                        name="nombre"
                        maxlength="100"
                        value="<?php echo htmlspecialchars($nombre, ENT_QUOTES, 'UTF-8'); ?>"
                        required
                    >
                </div>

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
                        minlength="6"
                        maxlength="255"
                        required
                    >
                </div>

                <div class="form-field">
                    <label for="confirmar_contrasenia">Confirmar contrasenia</label>
                    <input
                        type="password"
                        id="confirmar_contrasenia"
                        name="confirmar_contrasenia"
                        minlength="6"
                        maxlength="255"
                        required
                    >
                    <small class="password-status" id="passwordStatus"></small>
                </div>

                <button type="submit">Registrarse</button>
            </form>

            <p class="register-link">
                &iquest;Ya tienes cuenta?
                <a href="/TMO-rebirth/app/views/login.php">Inicia sesion aqui</a>
            </p>
        </section>
    </section>
</main>

</body>
</html>
