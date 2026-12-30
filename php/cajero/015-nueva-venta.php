<?php
// CafeTech - Nueva Venta
// Interfaz del prototipo en PHP: HTML aqui, estilos en estilos/css y JS en estilos/js.
// Solo es la interfaz: no tiene funcion ni conexion a base de datos.
?>
<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>CafeTech - Nueva Venta</title>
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
      <div><h2>Nueva Venta</h2><small>Cafetería escolar · TESCo</small></div>
      <div class="rol"><div class="avatar">C</div>Cajero</div>
    </header>
    <main class="contenido"><div class="venta">
  <section class="tarjeta">
    <h4>Toca un producto para agregarlo</h4>
    <div class="productos">
      <div class="producto"><strong>Latte</strong><div class="precio">$30</div><a class="btn" href="#">+ Agregar</a></div>
      <div class="producto"><strong>Croissant</strong><div class="precio">$25</div><a class="btn" href="#">+ Agregar</a></div>
    </div>
  </section>
  <section class="tarjeta columna">
    <h4>Venta actual</h4>
    <div class="linea-venta"><strong>Latte</strong><strong>$60</strong></div>
    <div class="cantidad">
      <button type="button" id="btn-menos">−</button>
      <strong id="cantidad">2</strong>
      <button type="button" id="btn-mas">+</button>
      <a class="quitar" href="#">Quitar</a>
    </div>
    <hr>
    <div class="total"><strong>Total</strong><span class="monto">$60.00</span></div>
    <a class="btn-grande" href="017-cobro-de-venta.php" style="margin-top:18px">Cobrar</a>
    <a class="btn-secundario" href="016-personalizar-receta.php" style="display:block;text-align:center">Personalizar ingredientes</a>
  </section>
</div></main>
    <footer class="pie">INTERFAZ 015 · R3 FN 6–8</footer>
  </div>
</div>

<script src="../estilos/js/emergentes.js"></script>
</body>
</html>
