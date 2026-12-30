<?php
// CafeTech - Panel de Inicio
// Interfaz del prototipo en PHP: HTML aqui, estilos en estilos/css y JS en estilos/js.
// Solo es la interfaz: no tiene funcion ni conexion a base de datos.
?>
<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>CafeTech - Panel de Inicio</title>
<link rel="stylesheet" href="../estilos/css/estilos.css">
</head>
<body>
<div class="layout">
  <aside class="menu">
    <div class="logo"><div class="ct">CT</div><span>CafeTech</span></div>
    <nav>
      <a href="005-panel-de-inicio.php" class="activo">Inicio</a>
      <a href="008-apertura-de-caja.php">Abrir caja</a>
      <a href="015-nueva-venta.php">Registrar venta</a>
      <a href="028-ventas-del-turno.php">Ventas del turno</a>
      <a href="029-disponibilidad-de-platillos.php">Disponibilidad de platillos</a>
      <a href="034-corte-y-cierre-de-caja.php">Corte y cierre de caja</a>
      <a href="012-buzon-de-quejas-y-sugerencias.php">Quejas y sugerencias</a>
    </nav>
    <a class="cerrar" href="../index.php">Cerrar sesión</a>
  </aside>
  <div class="principal">
    <header class="encabezado">
      <div><h2>Panel de Inicio</h2><small>Cafetería escolar · TESCo</small></div>
      <div class="rol"><div class="avatar">C</div>Cajero</div>
    </header>
    <main class="contenido"><h3>¿Qué quieres hacer hoy?</h3><div class="rejilla"><a class="opcion" href="008-apertura-de-caja.php"><div class="icono ambar">A</div><strong>Abrir caja</strong><span class="abrir">Abrir ›</span></a><a class="opcion" href="015-nueva-venta.php"><div class="icono azul">R</div><strong>Registrar venta</strong><span class="abrir">Abrir ›</span></a><a class="opcion" href="028-ventas-del-turno.php"><div class="icono ambar">V</div><strong>Ventas del turno</strong><span class="abrir">Abrir ›</span></a><a class="opcion" href="029-disponibilidad-de-platillos.php"><div class="icono azul">D</div><strong>Disponibilidad de platillos</strong><span class="abrir">Abrir ›</span></a><a class="opcion" href="034-corte-y-cierre-de-caja.php"><div class="icono ambar">C</div><strong>Corte y cierre de caja</strong><span class="abrir">Abrir ›</span></a><a class="opcion" href="012-buzon-de-quejas-y-sugerencias.php"><div class="icono azul">Q</div><strong>Quejas y sugerencias</strong><span class="abrir">Abrir ›</span></a></div></main>
    <footer class="pie">INTERFAZ 005 · R1–R5 FN 5</footer>
  </div>
</div>

<script src="../estilos/js/emergentes.js"></script>
</body>
</html>
