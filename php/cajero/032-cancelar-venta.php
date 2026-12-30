<?php
// CafeTech - Cancelar Venta
// Interfaz del prototipo en PHP: HTML aqui, estilos en estilos/css y JS en estilos/js.
// Solo es la interfaz: no tiene funcion ni conexion a base de datos.
?>
<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>CafeTech - Cancelar Venta</title>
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
      <div><h2>Cancelar Venta</h2><small>Cafetería escolar · TESCo</small></div>
      <div class="rol"><div class="avatar">C</div>Cajero</div>
    </header>
    <main class="contenido"><section class="tarjeta"><div class="campo"><label>Folio</label><input type="text" value="V-001"></div><div class="campo"><label>Motivo de cancelación</label><input type="text" value="Solicitud del cliente"></div><div class="campo"><label>¿Platillo preparado?</label><div class="chips"><button type="button" class="chip">Sí</button><button type="button" class="chip activo">No</button></div></div><p class="nota">Si ya fue preparado se registra merma; si no, se reintegran los insumos. La venta queda como Cancelada.</p><a class="btn" href="028-ventas-del-turno.php">Confirmar cancelación</a></section></main>
    <footer class="pie">INTERFAZ 032 · R5 FA 8.2</footer>
  </div>
</div>

<script src="../estilos/js/emergentes.js"></script>
</body>
</html>
