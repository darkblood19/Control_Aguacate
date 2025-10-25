<?php
session_start();
if (!isset($_SESSION['usuario'])) {
    header("Location: index.php");
    exit();
}
$rol = $_SESSION['rol'] ?? 'usuario';

require_once "conexion.php";

// Consulta los conteos
$peticiones = $conn->query("SELECT COUNT(*) AS total FROM peticiones")->fetch_assoc()['total'];
$ingresos = $conn->query("SELECT COUNT(*) AS total FROM ingresos")->fetch_assoc()['total'];
$proveedores = $conn->query("SELECT COUNT(*) AS total FROM proveedores")->fetch_assoc()['total'];
$beneficiarios = $conn->query("SELECT COUNT(*) AS total FROM beneficiarios")->fetch_assoc()['total'];
?>
<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="UTF-8">
<title>Dashboard - Control Aguacate</title>
<link rel="stylesheet" href="css/estilos.css">
<style>
/* Sidebar mejorado */
.sidebar {
    width: 240px;
    background: #219150;
    color: white;
    display: flex;
    flex-direction: column;
    padding-top: 30px;
    min-height: 100vh;
    box-shadow: 2px 0 10px rgba(0,0,0,0.04);
}
.sidebar-header {
    text-align: center;
    font-size: 1.5em;
    margin-bottom: 30px;
    font-weight: bold;
    letter-spacing: 1px;
}
.sidebar ul {
    list-style: none;
    padding: 0 0 0 0;
}
.sidebar li {
    display: flex;
    align-items: center;
    gap: 12px;
    padding: 14px 28px;
    font-size: 1.08em;
    cursor: pointer;
    border-left: 4px solid transparent;
    transition: background 0.2s, border-color 0.2s;
}
.sidebar li:hover, .sidebar li.active {
    background: #17643c;
    border-left: 4px solid #fff;
}
.sidebar li .icon {
    font-size: 1.3em;
}

/* Navbar mejorado */
.topbar {
    background: white;
    padding: 15px 30px;
    border-bottom: 1px solid #ddd;
    display: flex;
    align-items: center;
    justify-content: space-between;
}
.topbar h1 {
    font-size: 1.5em;
    font-weight: bold;
    color: #219150;
    margin: 0;
}
.cerrar-sesion-btn {
    background: #e53935;
    color: #fff;
    border: none;
    padding: 8px 22px;
    border-radius: 6px;
    font-size: 1em;
    font-weight: bold;
    cursor: pointer;
    transition: background 0.2s;
    display: flex;
    align-items: center;
    gap: 7px;
}
.cerrar-sesion-btn:hover {
    background: #b71c1c;
}

/* Ajuste para el contenido principal */
.content {
    flex: 1;
    display: flex;
    flex-direction: column;
    min-height: 100vh;
    background: #f4f6f8;
}

.dashboard-bienvenida {
    text-align: center;
    margin-bottom: 30px;
}
.dashboard-bienvenida h2 {
    font-size: 2.2em;
    margin-bottom: 10px;
    font-weight: bold;
}
.dashboard-bienvenida p {
    color: #555;
    font-size: 1.1em;
}
.dashboard-tarjetas {
    display: flex;
    flex-wrap: wrap;
    justify-content: center;
    gap: 30px;
}
.tarjeta {
    width: 260px;
    height: 180px;
    border-radius: 18px;
    color: #fff;
    display: flex;
    flex-direction: column;
    align-items: center;
    justify-content: center;
    font-size: 1.2em;
    box-shadow: 0 2px 10px rgba(0,0,0,0.08);
    transition: transform 0.2s;
}
.tarjeta:hover {
    transform: translateY(-5px) scale(1.03);
}
.tarjeta.azul { background: #0288d1; }
.tarjeta.amarillo { background: #774d04ff; }
.tarjeta.verde { background: #43a047; }
.tarjeta.rojo { background: #e53935; }
.tarjeta .icono {
    font-size: 2.5em;
    margin-bottom: 10px;
}
.tarjeta .titulo {
    font-weight: bold;
    font-size: 1.1em;
}
.tarjeta .valor {
    font-size: 2em;
    margin-top: 5px;
}
</style>
</head>
<body>
<div class="layout">
    <aside class="sidebar">
        <div class="sidebar-header">
            <span>🥑</span> <span style="font-size:0.9em;">Aguacate</span>
        </div>
        <ul>
            <li onclick="mostrarSeccion('produccion')"><span class="icon">📦</span> Producción</li>
            <li onclick="mostrarSeccion('inventario')"><span class="icon">📊</span> Inventario</li>
            <li onclick="mostrarSeccion('reportes')"><span class="icon">📑</span> Reportes</li>
            <li onclick="mostrarSeccion('personal')"><span class="icon">👥</span> Personal</li>
            <?php if ($rol === 'admin'): ?>
            <li onclick="mostrarSeccion('tierras')"><span class="icon">🏠</span> Tierras</li>
            <li onclick="mostrarSeccion('usuarios')"><span class="icon">🧑‍💼</span> Usuarios</li>
            <li onclick="mostrarSeccion('provedores')"><span class="icon">🚌</span> Provedores</li>
            <?php endif; ?>
        </ul>
    </aside>
    <main class="content">
        <header class="topbar">
            <h1>Dashboard</h1>
            <button class="cerrar-sesion-btn" onclick="cerrarSesion()">
                <span>⏻</span> Cerrar sesión
            </button>
        </header>
        <section id="seccion-contenido">
            <div class="dashboard-bienvenida">
                <h2>Bienvenido al Panel Inicial</h2>
                <p>Resumen general del sistema</p>
            </div>
            <div class="dashboard-tarjetas">
                <div class="tarjeta azul">
                    <div class="icono">📄</div>
                    <div class="titulo">Reportes</div>
                    <div class="valor"><?php echo $peticiones; ?></div>
                </div>
                <div class="tarjeta amarillo">
                    <div class="icono">🏠</div>
                    <div class="titulo">Tierras</div>
                    <div class="valor"><?php echo $ingresos; ?></div>
                </div>
                <div class="tarjeta verde">
                    <div class="icono">💵</div>
                    <div class="titulo">Proveedores</div>
                    <div class="valor"><?php echo $proveedores; ?></div>
                </div>
            </div>
        </section>
    </main>
</div>
<script src="js/app.js"></script>
</body>
</html> 
