<?php
session_start();
if (!isset($_SESSION['logueado']) || $_SESSION['logueado'] !== true) {
    header('Location: ../login.php');
    exit;
}
include __DIR__ . '/../conexion.php';
$id = intval($_GET['id']);
$contacto = mysqli_fetch_assoc(mysqli_query($conexion, "SELECT * FROM contacto WHERE id=$id"));
if (!$contacto) { header('Location: contactos.php'); exit; }

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $nombres = mysqli_real_escape_string($conexion, $_POST['nombres']);
    $genero = mysqli_real_escape_string($conexion, $_POST['genero']);
    $fecha = mysqli_real_escape_string($conexion, $_POST['fecha_nacimiento']);
    $telefono = mysqli_real_escape_string($conexion, $_POST['telefono']);
    $email = mysqli_real_escape_string($conexion, $_POST['email']);
    $linkedin = mysqli_real_escape_string($conexion, $_POST['linkedin']);
    $sangre = mysqli_real_escape_string($conexion, $_POST['tipo_sangre']);
    mysqli_query($conexion, "UPDATE contacto SET
    nombres='$nombres',genero='$genero',fecha_nacimiento='$fecha',telefono='$telefono',email='$email',linkedin='$linkedin',tipo_sangre='$sangre'
    WHERE id=$id");
    header('Location: contactos.php');
    exit;
}
?>
<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Editar Contacto — Agenda Rivera</title>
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
        <div class="form-card" id="form-edit-contact">
            <div class="form-card__header">
                <div class="form-card__header-icon"><i class="fas fa-pen-to-square"></i></div>
                <div class="form-card__header-text">
                    <h2>Editar Contacto</h2>
                    <p>Modificando datos de <strong><?= htmlspecialchars($contacto['nombres']) ?></strong></p>
                </div>
            </div>
            <div class="form-card__body">
                <form method="POST" id="edit-contact-form">
                    <div class="form-grid">
                        <div class="form-group form-group--full">
                            <label class="form-label" for="input-nombres"><i class="fas fa-user"></i>Nombres Completos</label>
                            <input type="text" name="nombres" id="input-nombres" class="form-input" value="<?= htmlspecialchars($contacto['nombres']) ?>" required>
                        </div>
                        <div class="form-group">
                            <label class="form-label" for="input-genero"><i class="fas fa-venus-mars"></i>Género</label>
                            <select name="genero" id="input-genero" class="form-select" required>
                                <?php foreach (['Masculino', 'Femenino', 'Otro'] as $g): ?>
                                    <option <?= $contacto['genero'] == $g ? 'selected' : '' ?>><?= $g ?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <div class="form-group">
                            <label class="form-label" for="input-fecha"><i class="far fa-calendar"></i>Fecha de Nacimiento</label>
                            <input type="date" name="fecha_nacimiento" id="input-fecha" class="form-input" value="<?= $contacto['fecha_nacimiento'] ?>" required>
                        </div>
                        <div class="form-group">
                            <label class="form-label" for="input-telefono"><i class="fas fa-phone"></i>Teléfono</label>
                            <input type="text" name="telefono" id="input-telefono" class="form-input" value="<?= htmlspecialchars($contacto['telefono']) ?>" required>
                        </div>
                        <div class="form-group">
                            <label class="form-label" for="input-email"><i class="fas fa-envelope"></i>Correo Electrónico</label>
                            <input type="email" name="email" id="input-email" class="form-input" value="<?= htmlspecialchars($contacto['email']) ?>" required>
                        </div>
                        <div class="form-group">
                            <label class="form-label" for="input-linkedin"><i class="fab fa-linkedin"></i>LinkedIn</label>
                            <input type="text" name="linkedin" id="input-linkedin" class="form-input" value="<?= htmlspecialchars($contacto['linkedin']) ?>" placeholder="linkedin.com/in/tuperfil">
                        </div>
                        <div class="form-group">
                            <label class="form-label" for="input-sangre"><i class="fas fa-droplet"></i>Tipo de Sangre</label>
                            <select name="tipo_sangre" id="input-sangre" class="form-select" required>
                                <?php foreach (['O+', 'O-', 'A+', 'A-', 'B+', 'B-', 'AB+', 'AB-'] as $s): ?>
                                    <option <?= $contacto['tipo_sangre'] == $s ? 'selected' : '' ?>><?= $s ?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                    </div>
                    <div class="form-actions">
                        <button type="submit" class="btn-primary-gradient" id="btn-update"><i class="fas fa-check"></i> Actualizar</button>
                        <a href="contactos.php" class="btn-outline" id="btn-cancel"><i class="fas fa-arrow-left"></i> Cancelar</a>
                    </div>
                </form>
            </div>
        </div>
    </main>

</body>
</html>