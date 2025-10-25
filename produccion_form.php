<?php
session_start();
require_once "conexion.php";
$rol = $_SESSION['rol'] ?? 'usuario';
$usuario = $_SESSION['usuario'] ?? '';

if ($rol === 'usuario') {
?>
<div class="form-usuario">
    <h3>Registrar Producción</h3>
    <form method="post" action="registrar_produccion.php" style="display:flex;flex-direction:column;gap:10px;">
        <input type="hidden" name="usuario" value="<?php echo htmlspecialchars($usuario); ?>">
        <input type="date" name="fecha" required>
        <input type="number" name="cantidad" placeholder="Cantidad (kg)" min="1" required>
        <input type="text" name="descripcion" placeholder="Descripción (opcional)">
        <button type="submit">Registrar</button>
    </form>
</div> 
<?php
} else if ($rol === 'admin') {
    // Mostrar tabla de registros
    $res = $conn->query("SELECT * FROM produccion ORDER BY fecha DESC");
    ?>
    <h3 style="text-align:center;margin:20px 0;">Registros de Producción</h3>
    <div style="overflow-x:auto;">
    <table style="margin:auto;min-width:400px;border-collapse:collapse;">
        <tr style="background:#219150;color:#fff;">
            <th style="padding:8px;">Usuario</th>
            <th style="padding:8px;">Fecha</th>
            <th style="padding:8px;">Cantidad (kg)</th>
            <th style="padding:8px;">Descripción</th>
        </tr>
        <?php while($row = $res->fetch_assoc()): ?>
        <tr style="background:#fff;">
            <td style="padding:8px;"><?php echo htmlspecialchars($row['usuario']); ?></td>
            <td style="padding:8px;"><?php echo htmlspecialchars($row['fecha']); ?></td>
            <td style="padding:8px;"><?php echo htmlspecialchars($row['cantidad']); ?></td>
            <td style="padding:8px;"><?php echo htmlspecialchars($row['descripcion']); ?></td>
        </tr>
        <?php endwhile; ?>
    </table>
    </div>
<?php
}
?>