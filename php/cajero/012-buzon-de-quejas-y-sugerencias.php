<?php
// CafeTech - Buzón de Quejas y Sugerencias
// Interfaz del prototipo en PHP: HTML aqui, estilos en estilos/css y JS en estilos/js.
// Solo es la interfaz: no tiene funcion ni conexion a base de datos.
?>
<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>CafeTech - Buzón de Quejas y Sugerencias</title>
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
      <a href="028-ventas-del-turno.php">Ventas del turno</a>
      <a href="029-disponibilidad-de-platillos.php">Disponibilidad de platillos</a>
      <a href="034-corte-y-cierre-de-caja.php">Corte y cierre de caja</a>
      <a href="012-buzon-de-quejas-y-sugerencias.php" class="activo">Quejas y sugerencias</a>
    </nav>
    <a class="cerrar" href="../index.php">Cerrar sesión</a>
  </aside>
  <div class="principal">
    <header class="encabezado">
      <div><h2>Buzón de Quejas y Sugerencias</h2><small>Cafetería escolar · TESCo</small></div>
      <div class="rol"><div class="avatar">C</div>Cajero</div>
    </header>
    <main class="contenido"><section class="tarjeta"><div class="campo"><label>Tipo (queja / sugerencia)</label><div class="chips"><button type="button" class="chip activo">Queja</button><button type="button" class="chip">Sugerencia</button></div></div><div class="campo"><label>Asunto</label><input type="text" value="Servicio"></div><div class="campo"><label>Descripción</label><input type="text" value="Demora en atención"></div><a class="btn" href="#" data-abrir-modal="modal-013">Registrar</a></section></main>
    <footer class="pie">INTERFAZ 012 · R2 FN 6–9</footer>
  </div>
</div>

<div class="modal-fondo" id="modal-013"><section class="aviso">
      <div class="circulo exito">✓</div>
      <h3>Registro exitoso</h3>
      
      <div class="botones"><a class="btn" href="005-panel-de-inicio.php">Aceptar</a></div>
    </section></div>

<script src="../estilos/js/emergentes.js"></script>
</body>
</html>
