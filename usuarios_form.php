<?php
session_start();
require_once "conexion.php";
$rol = $_SESSION['rol'] ?? 'usuario';
if ($rol !== 'admin') exit;

// Obtener tierras disponibles de la base de datos
$tierras = [];
$res = $conn->query("SELECT id, usuario FROM usuarios");
while ($row = $res->fetch_assoc()) {
    $tierras[] = $row;
}
?>
<link rel="stylesheet" href="css/estilos.css">
<div class="form-usuario">
    <h3>Alta de Usuario</h3>
    <form method="post" action="alta_usuario.php" style="display:flex;flex-direction:column;gap:10px;">
        <input type="text" name="usuario" placeholder="Usuario" required>
        <input type="password" name="clave" placeholder="Contraseña" required>
        <select name="rol" required>
            <option value="usuario">Trabajador</option>
            <option value="admin">Administrador</option>
        </select>
        <select name="tierra_id" required>
            <option value="">Selecciona una tierra</option>
            <?php foreach($tierras as $tierra): ?>
                <option value="<?= $tierra['id'] ?>"><?= htmlspecialchars($tierra['nombre']) ?></option>
            <?php endforeach; ?>
        </select>
        <input type="text" name="puesto" placeholder="Puesto" required>
        <button type="submit">Registrar</button>
    </form>
</div>  