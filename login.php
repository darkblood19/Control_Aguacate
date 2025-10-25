<?php
session_start();
require_once "conexion.php";
$data = json_decode(file_get_contents("php://input"), true);
$usuario = $data['usuario'];
$clave = $data['clave'];

$stmt = $conn->prepare("SELECT clave, rol FROM usuarios WHERE usuario=?");
$stmt->bind_param("s", $usuario);
$stmt->execute();
$stmt->bind_result($clave_hash, $rol);
if ($stmt->fetch() && password_verify($clave, $clave_hash)) {
    $_SESSION['usuario'] = $usuario;
    $_SESSION['rol'] = $rol;
    echo json_encode(["success" => true]);
} else {
    echo json_encode(["success" => false]);
}
?>  