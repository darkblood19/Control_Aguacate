<?php
session_start();
$data = json_decode(file_get_contents("php://input"), true);
$_SESSION['usuario'] = $data['usuario'];
// Asigna el rol según el usuario
if ($data['usuario'] === 'admin') {
    $_SESSION['rol'] = 'admin';
} else {
    $_SESSION['rol'] = 'usuario';
}
echo json_encode(["success" => true]);
?>