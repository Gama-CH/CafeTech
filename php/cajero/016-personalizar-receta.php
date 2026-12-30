<?php
// CafeTech - Personalizar Receta
// Interfaz del prototipo en PHP: HTML aqui, estilos en estilos/css y JS en estilos/js.
// Solo es la interfaz: no tiene funcion ni conexion a base de datos.
?>
<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>CafeTech - Personalizar Receta</title>
<link rel="stylesheet" href="../estilos/css/estilos.css">
</head>
<body>
<div class="layout">
  <aside class="menu">
    <div class="logo"><div class="ct">CT</div><span>CafeTech</span></div>
    <nav>
      <a href="005-panel-de-inicio.php">Inicio</a>
      <a href="008-apertura-de-caja.php">Abrir caja</a>
      <a href="015-nueva-venta.php" class="activo">Registrar venta</a>
      <a href="028-ventas-del-turno.php">Ventas del turno</a>
      <a href="029-disponibilidad-de-platillos.php">Disponibilidad de platillos</a>
      <a href="034-corte-y-cierre-de-caja.php">Corte y cierre de caja</a>
      <a href="012-buzon-de-quejas-y-sugerencias.php">Quejas y sugerencias</a>
    </nav>
    <a class="cerrar" href="../index.php">Cerrar sesión</a>
  </aside>
  <div class="principal">
    <header class="encabezado">
      <div><h2>Personalizar Receta</h2><small>Cafetería escolar · TESCo</small></div>
      <div class="rol"><div class="avatar">C</div>Cajero</div>
    </header>
    <main class="contenido"><section class="tarjeta"><div class="fila"><div class="campo"><label>Producto</label><input type="text" value="Latte (2)"></div><div class="campo"><label>Leche</label><div class="chips"><button type="button" class="chip">Agregar</button><button type="button" class="chip">Quitar</button><button type="button" class="chip activo">Modificar</button></div></div></div><div class="fila"><div class="campo"><label>Café</label><input type="text" value="1 porción"></div><div class="campo"><label>Total actualizado</label><input type="text" value="$60.00"></div></div><a class="btn" href="015-nueva-venta.php">Aceptar</a></section></main>
    <footer class="pie">INTERFAZ 016 · R3 FN 9–11</footer>
  </div>
</div>

<script src="../estilos/js/emergentes.js"></script>
</body>
</html>
