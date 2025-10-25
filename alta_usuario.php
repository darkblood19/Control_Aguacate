<?php
require_once "conexion.php";
session_start();
if (!isset($_SESSION['rol']) || $_SESSION['rol'] !== 'admin') {
    header("Location: dashboard.php?msg=Acceso+denegado");
    exit();
}
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $usuario = trim($_POST['usuario']);
    $clave = trim($_POST['clave']);
    $rol = ($_POST['rol'] === 'admin') ? 'admin' : 'usuario';
    $tierra_id = isset($_POST['tierra_id']) ? intval($_POST['tierra_id']) : null;
    $puesto = trim($_POST['puesto']);

    // Validaciones básicas
    if (
        strlen($usuario) < 3 || strlen($usuario) > 50 ||
        strlen($clave) < 4 || strlen($clave) > 255 ||
        strlen($puesto) < 2 || strlen($puesto) > 50 ||
        empty($tierra_id)
    ) {
        header("Location: dashboard.php?msg=Datos+inv%C3%A1lidos");
        exit();
    }

    // Hashear la contraseña (más seguro que md5)
    $clave_hash = password_hash($clave, PASSWORD_DEFAULT);

    $stmt = $conn->prepare("INSERT INTO usuarios (usuario, clave, rol, tierra_id, puesto) VALUES (?, ?, ?, ?, ?)");
    $stmt->bind_param("sssis", $usuario, $clave_hash, $rol, $tierra_id, $puesto);
    if ($stmt->execute()) {
        header("Location: dashboard.php?msg=Usuario+registrado");
    } else {
        header("Location: dashboard.php?msg=Error:+usuario+ya+existe");
    }
    exit();
}
?> 