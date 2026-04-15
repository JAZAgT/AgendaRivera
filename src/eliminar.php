<?php
session_start();
if (!isset($_SESSION['logueado']) || $_SESSION['logueado'] !== true) {
    header('Location: ../login.php');
    exit;
}
include __DIR__ . '/../conexion.php';
$id = intval($_GET['id']);
mysqli_query($conexion, "DELETE FROM contacto WHERE id=$id");
header('Location: contactos.php');
exit;
?>