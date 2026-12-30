<?php
// CafeTech - Bandeja de Quejas y Sugerencias (Gerente / Administrador)
// Interfaz del prototipo en PHP: HTML aqui, estilos en estilos/css y JS en estilos/js.
// Solo es la interfaz: no tiene funcion ni conexion a base de datos.
?>
<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>CafeTech - Bandeja de Quejas y Sugerencias</title>
<link rel="stylesheet" href="../estilos/css/estilos.css">
</head>
<body>
<div class="layout">
  <aside class="menu">
    <div class="logo"><div class="ct">CT</div><span>CafeTech</span></div>
    <nav>
      <a href="007-panel-de-inicio.php">Inicio</a>
      <a href="070-centro-de-autorizaciones.php">Autorizaciones</a>
      <a href="076-proveedores.php">Gestionar proveedores</a>
      <a href="085-registro-de-empleados.php">Registrar empleados</a>
      <a href="110-empleados.php">Consultar empleados</a>
      <a href="090-bandeja-de-quejas-y-sugerencias.php" class="activo">Quejas y sugerencias</a>
      <a href="097-recetas-y-costos.php">Recetas y costos</a>
      <a href="121-margenes-de-seguridad.php">Márgenes de seguridad</a>
      <a href="125-orden-de-compra-sugerida.php">Orden de compra</a>
    </nav>
    <a class="cerrar" href="../index.php">Cerrar sesión</a>
  </aside>
  <div class="principal">
    <header class="encabezado">
      <div><h2>Bandeja de Quejas y Sugerencias</h2><small>Cafetería escolar · TESCo</small></div>
      <div class="rol"><div class="avatar">G</div>Gerente / Administrador</div>
    </header>
    <main class="contenido"><section class="tarjeta"><table><tr><th>Tipo</th><th>Asunto</th><th>Usuario</th><th>Fecha</th><th>Estado</th></tr><tr class="seleccionada"><td>Queja</td><td>Servicio</td><td>cajero01</td><td>14/12/2026</td><td><span class="estado pendiente">Pendiente</span></td></tr><tr><td>Sugerencia</td><td>Menú</td><td>cajero01</td><td>14/12/2026</td><td><span class="estado pendiente">Pendiente</span></td></tr></table><p class="filtros">La fila resaltada es la seleccionada.</p><div class="acciones"><a class="btn" href="091-detalle-de-queja.php">Ver detalle</a></div></section></main>
    <footer class="pie">INTERFAZ 090 · R14 FN 6–8</footer>
  </div>
</div>
<script src="../estilos/js/emergentes.js"></script>
</body>
</html>
