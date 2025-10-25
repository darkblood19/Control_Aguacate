<?php
session_start();
require_once "conexion.php";
$rol = $_SESSION['rol'] ?? '';
$usuario = $_SESSION['usuario'] ?? '';
?>
<h1>Reportes</h1>
<?php if ($rol === 'admin'): ?>
    <h2>Registros de Reportes</h2>
    <table border="1">
        <thead>
            <tr>
                <th>ID</th>
                <th>Usuario</th>
                <th>Fecha</th>
                <th>Descripción</th>
            </tr>
        </thead>
        <tbody>
            <?php
            $res = $conn->query("SELECT * FROM reportes ORDER BY fecha DESC");
            while($row = $res->fetch_assoc()): ?>
            <tr>
                <td><?php echo htmlspecialchars($row['id']); ?></td>
                <td><?php echo htmlspecialchars($row['usuario']); ?></td>
                <td><?php echo htmlspecialchars($row['fecha']); ?></td>
                <td><?php echo htmlspecialchars($row['descripcion']); ?></td>
            </tr>
            <?php endwhile; ?>
        </tbody>
    </table>
<?php elseif ($rol === 'usuario'): ?>
    <h2>Formulario de Reporte</h2>
    <form action="guardar_reporte.php" method="POST">
        <input type="hidden" name="usuario" value="<?php echo htmlspecialchars($usuario); ?>">
        <label for="descripcion">Descripción del reporte:</label><br>
        <textarea name="descripcion" id="descripcion" rows="4" cols="50" required></textarea><br><br>
        <input type="submit" value="Enviar Reporte">
    </form>
<?php else: ?>
    <p>No tienes acceso a esta página. Por favor inicia sesión.</p>
<?php endif; ?>
