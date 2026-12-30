<?php
// CafeTech - Ventas del Turno
// Interfaz del prototipo en PHP: HTML aqui, estilos en estilos/css y JS en estilos/js.
// Solo es la interfaz: no tiene funcion ni conexion a base de datos.
?>
<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>CafeTech - Ventas del Turno</title>
<link rel="stylesheet" href="../estilos/css/estilos.css">
</head>
<body>
<div class="layout">
  <aside class="menu">
    <div class="logo"><div class="ct">CT</div><span>CafeTech</span></div>
    <nav>
      <a href="005-panel-de-inicio.php">Inicio</a>
      <a href="008-apertura-de-caja.php">Abrir caja</a>
      <a href="015-nueva-venta.php">Registrar venta</a>
      <a href="028-ventas-del-turno.php" class="activo">Ventas del turno</a>
      <a href="029-disponibilidad-de-platillos.php">Disponibilidad de platillos</a>
      <a href="034-corte-y-cierre-de-caja.php">Corte y cierre de caja</a>
      <a href="012-buzon-de-quejas-y-sugerencias.php">Quejas y sugerencias</a>
    </nav>
    <a class="cerrar" href="../index.php">Cerrar sesión</a>
  </aside>
  <div class="principal">
    <header class="encabezado">
      <div><h2>Ventas del Turno</h2><small>Cafetería escolar · TESCo</small></div>
      <div class="rol"><div class="avatar">C</div>Cajero</div>
    </header>
    <main class="contenido"><section class="tarjeta"><table>
  <tr><th>Folio</th><th>Hora</th><th>Productos</th><th>Método</th><th>Total</th></tr>
  <tr class="seleccionada"><td>V-001</td><td>10:30</td><td>2 Latte</td><td>Efectivo</td><td>$60</td></tr>
</table>
<p class="nota" style="color:#7a8699;font-size:11px">La fila resaltada es la seleccionada.</p>
<div class="acciones">
  <a class="btn" href="030-autorizacion-de-supervisor.php">Modificar</a>
  <a class="btn-rojo" href="030-autorizacion-de-supervisor.php">Cancelar venta</a>
  <a class="btn-secundario" href="029-disponibilidad-de-platillos.php">Disponibilidad de Platillos</a>
  <a class="btn-secundario" href="034-corte-y-cierre-de-caja.php">Corte y Cierre de Caja</a>
</div></section></main>
    <footer class="pie">INTERFAZ 028 · R5 FN 7–10</footer>
  </div>
</div>

<script src="../estilos/js/emergentes.js"></script>
</body>
</html>
