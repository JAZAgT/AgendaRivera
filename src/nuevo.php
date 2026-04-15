<?php
session_start();
if (!isset($_SESSION['logueado']) || $_SESSION['logueado'] !== true) {
    header('Location: ../login.php');
    exit;
}
include __DIR__ . '/../conexion.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $nombres = mysqli_real_escape_string($conexion, $_POST['nombres']);
    $genero = mysqli_real_escape_string($conexion, $_POST['genero']);
    $fecha = mysqli_real_escape_string($conexion, $_POST['fecha_nacimiento']);
    $telefono = mysqli_real_escape_string($conexion, $_POST['telefono']);
    $email = mysqli_real_escape_string($conexion, $_POST['email']);
    $linkedin = mysqli_real_escape_string($conexion, $_POST['linkedin']);
    $sangre = mysqli_real_escape_string($conexion, $_POST['tipo_sangre']);
    mysqli_query($conexion, "INSERT INTO contacto (nombres,genero,fecha_nacimiento,telefono,email,linkedin,tipo_sangre)
    VALUES ('$nombres','$genero','$fecha','$telefono','$email','$linkedin','$sangre')");
    header('Location: contactos.php');
    exit;
}
?>
<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Nuevo Contacto — Agenda Rivera</title>
    <link rel="stylesheet" href="../assets/css/styles.css">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css" rel="stylesheet">
</head>

<body class="form-page">

    <header class="app-header">
        <a href="contactos.php" class="app-header__brand">
            <div class="app-header__brand-icon"><i class="fas fa-address-book"></i></div>
            Agenda Rivera
        </a>
    </header>

    <main class="app-main">
        <div class="form-card" id="form-new-contact">
            <div class="form-card__header">
                <div class="form-card__header-icon"><i class="fas fa-user-plus"></i></div>
                <div class="form-card__header-text">
                    <h2>Nuevo Contacto</h2>
                    <p>Completa los datos para registrar un nuevo contacto</p>
                </div>
            </div>
            <div class="form-card__body">
                <form method="POST" id="new-contact-form">
                    <div class="form-grid">
                        <div class="form-group form-group--full">
                            <label class="form-label" for="input-nombres"><i class="fas fa-user"></i>Nombres Completos</label>
                            <input type="text" name="nombres" id="input-nombres" class="form-input" placeholder="Ej: Juan Carlos Pérez" required>
                        </div>
                        <div class="form-group">
                            <label class="form-label" for="input-genero"><i class="fas fa-venus-mars"></i>Género</label>
                            <select name="genero" id="input-genero" class="form-select" required>
                                <option value="" disabled selected>Seleccionar...</option>
                                <option value="Masculino">Masculino</option>
                                <option value="Femenino">Femenino</option>
                                <option value="Otro">Otro</option>
                            </select>
                        </div>
                        <div class="form-group">
                            <label class="form-label" for="input-fecha"><i class="far fa-calendar"></i>Fecha de Nacimiento</label>
                            <input type="date" name="fecha_nacimiento" id="input-fecha" class="form-input" required>
                        </div>
                        <div class="form-group">
                            <label class="form-label" for="input-telefono"><i class="fas fa-phone"></i>Teléfono</label>
                            <input type="text" name="telefono" id="input-telefono" class="form-input" placeholder="Ej: 987654321" required>
                        </div>
                        <div class="form-group">
                            <label class="form-label" for="input-email"><i class="fas fa-envelope"></i>Correo Electrónico</label>
                            <input type="email" name="email" id="input-email" class="form-input" placeholder="correo@ejemplo.com" required>
                        </div>
                        <div class="form-group">
                            <label class="form-label" for="input-linkedin"><i class="fab fa-linkedin"></i>LinkedIn</label>
                            <input type="text" name="linkedin" id="input-linkedin" class="form-input" placeholder="linkedin.com/in/tuperfil">
                        </div>
                        <div class="form-group">
                            <label class="form-label" for="input-sangre"><i class="fas fa-droplet"></i>Tipo de Sangre</label>
                            <select name="tipo_sangre" id="input-sangre" class="form-select" required>
                                <option value="" disabled selected>Seleccionar...</option>
                                <option value="O+">O+</option><option value="O-">O-</option>
                                <option value="A+">A+</option><option value="A-">A-</option>
                                <option value="B+">B+</option><option value="B-">B-</option>
                                <option value="AB+">AB+</option><option value="AB-">AB-</option>
                            </select>
                        </div>
                    </div>
                    <div class="form-actions">
                        <button type="submit" class="btn-primary-gradient" id="btn-save"><i class="fas fa-check"></i> Guardar</button>
                        <a href="contactos.php" class="btn-outline" id="btn-cancel"><i class="fas fa-arrow-left"></i> Cancelar</a>
                    </div>
                </form>
            </div>
        </div>
    </main>

</body>
</html>