<?php
// CafeTech - Cobro de Venta
// Interfaz del prototipo en PHP: HTML aqui, estilos en estilos/css y JS en estilos/js.
// Solo es la interfaz: no tiene funcion ni conexion a base de datos.
?>
<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>CafeTech - Cobro de Venta</title>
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
      <div><h2>Cobro de Venta</h2><small>Cafetería escolar · TESCo</small></div>
      <div class="rol"><div class="avatar">C</div>Cajero</div>
    </header>
    <main class="contenido"><section class="tarjeta"><div class="fila"><div class="campo"><label>Método de pago</label><div class="chips"><button type="button" class="chip activo">Efectivo</button><button type="button" class="chip">Tarjeta</button><button type="button" class="chip">Digital</button></div></div><div class="campo"><label>Total</label><input type="text" value="$60.00"></div></div><div class="fila"><div class="campo"><label>Monto recibido</label><input type="text" value="$100.00"></div><div class="campo"><label>Cambio</label><input type="text" value="$40.00"></div></div><a class="btn" href="#" data-abrir-modal="modal-018">Confirmar cobro</a></section></main>
    <footer class="pie">INTERFAZ 017 · R3 FN 12–13</footer>
  </div>
</div>

<div class="modal-fondo" id="modal-018"><section class="aviso">
      <div class="circulo exito">✓</div>
      <h3>Venta registrada exitosamente</h3>
      
      <div class="botones"><a class="btn" href="023-ticket-de-venta-y-comanda.php">Aceptar</a></div>
    </section></div>

<script src="../estilos/js/emergentes.js"></script>
</body>
</html>
