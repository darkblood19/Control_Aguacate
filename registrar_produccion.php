<?php
session_start();
require_once "conexion.php";
if ($_SERVER['REQUEST_METHOD'] === 'POST' && ($_SESSION['rol'] ?? '') === 'usuario') {
    $usuario = $_SESSION['usuario'];
    $fecha = $_POST['fecha'];
    $cantidad = intval($_POST['cantidad']);
    $descripcion = trim($_POST['descripcion']);

    if ($cantidad > 0 && $fecha) {
        $stmt = $conn->prepare("INSERT INTO produccion (usuario, fecha, cantidad, descripcion) VALUES (?, ?, ?, ?)");
        $stmt->bind_param("ssis", $usuario, $fecha, $cantidad, $descripcion);
        $stmt->execute();
    }
}
header("Location: dashboard.php?msg=Produccion+registrada");
exit();
?> 