<?php
session_start();

// --- Credenciales hardcodeadas ---
$USUARIO_VALIDO = 'admin';
$CLAVE_VALIDA   = 'admin123';

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $usuario = trim($_POST['usuario'] ?? '');
    $clave   = trim($_POST['clave'] ?? '');

    if ($usuario === $USUARIO_VALIDO && $clave === $CLAVE_VALIDA) {
        $_SESSION['logueado'] = true;
        $_SESSION['usuario']  = $usuario;
        header('Location: index.php');
        exit;
    } else {
        $error = 'Usuario o contraseña incorrectos';
    }
}

// Si ya está logueado, redirigir
if (isset($_SESSION['logueado']) && $_SESSION['logueado'] === true) {
    header('Location: index.php');
    exit;
}
?>
<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Iniciar Sesión — Agenda Rivera</title>
    <link rel="stylesheet" href="assets/css/styles.css">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css" rel="stylesheet">
</head>

<body class="login-page">

    <!-- Decorative background shapes -->
    <div class="login-bg">
        <div class="login-bg__shape login-bg__shape--1"></div>
        <div class="login-bg__shape login-bg__shape--2"></div>
        <div class="login-bg__shape login-bg__shape--3"></div>
    </div>

    <div class="login-wrapper">

        <!-- Login Card -->
        <div class="login-card" id="login-card">

            <!-- Logo / Brand -->
            <div class="login-card__brand">
                <div class="login-card__logo">
                    <i class="fas fa-address-book"></i>
                </div>
                <h1 class="login-card__title">Agenda Rivera</h1>
                <p class="login-card__subtitle">Inicia sesión para continuar</p>
            </div>

            <!-- Error message -->
            <?php if ($error): ?>
                <div class="login-alert" id="login-alert">
                    <i class="fas fa-circle-exclamation"></i>
                    <span><?= htmlspecialchars($error) ?></span>
                </div>
            <?php endif; ?>

            <!-- Form -->
            <form method="POST" class="login-form" id="login-form" autocomplete="off">

                <div class="login-field">
                    <div class="login-field__icon">
                        <i class="fas fa-user"></i>
                    </div>
                    <input
                        type="text"
                        name="usuario"
                        id="input-usuario"
                        class="login-field__input"
                        placeholder="Usuario"
                        required
                        autofocus
                        value="<?= htmlspecialchars($_POST['usuario'] ?? '') ?>"
                    >
                </div>

                <div class="login-field">
                    <div class="login-field__icon">
                        <i class="fas fa-lock"></i>
                    </div>
                    <input
                        type="password"
                        name="clave"
                        id="input-clave"
                        class="login-field__input"
                        placeholder="Contraseña"
                        required
                    >
                    <button type="button" class="login-field__toggle" id="toggle-password" tabindex="-1">
                        <i class="fas fa-eye"></i>
                    </button>
                </div>

                <button type="submit" class="login-btn" id="login-btn">
                    <span>Iniciar Sesión</span>
                    <i class="fas fa-arrow-right"></i>
                </button>

            </form>

            <!-- Footer -->
            <div class="login-card__footer">
                <i class="fas fa-shield-halved"></i>
                Acceso protegido — Agenda Rivera &copy; <?= date('Y') ?>
            </div>

        </div>

    </div>

    <script>
        // Toggle password visibility
        const toggleBtn = document.getElementById('toggle-password');
        const passInput = document.getElementById('input-clave');
        if (toggleBtn && passInput) {
            toggleBtn.addEventListener('click', function () {
                const isPassword = passInput.type === 'password';
                passInput.type = isPassword ? 'text' : 'password';
                this.querySelector('i').className = isPassword ? 'fas fa-eye-slash' : 'fas fa-eye';
            });
        }

        // Remove alert after 4s
        const alert = document.getElementById('login-alert');
        if (alert) {
            setTimeout(() => {
                alert.style.opacity = '0';
                alert.style.transform = 'translateY(-8px)';
                setTimeout(() => alert.remove(), 300);
            }, 4000);
        }
    </script>

</body>

</html>
