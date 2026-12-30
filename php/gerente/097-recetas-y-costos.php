<?php
// CafeTech - Recetas y Costos (Gerente / Administrador)
// Interfaz del prototipo en PHP: HTML aqui, estilos en estilos/css y JS en estilos/js.
// Solo es la interfaz: no tiene funcion ni conexion a base de datos.
?>
<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>CafeTech - Recetas y Costos</title>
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
      <a href="090-bandeja-de-quejas-y-sugerencias.php">Quejas y sugerencias</a>
      <a href="097-recetas-y-costos.php" class="activo">Recetas y costos</a>
      <a href="121-margenes-de-seguridad.php">Márgenes de seguridad</a>
      <a href="125-orden-de-compra-sugerida.php">Orden de compra</a>
    </nav>
    <a class="cerrar" href="../index.php">Cerrar sesión</a>
  </aside>
  <div class="principal">
    <header class="encabezado">
      <div><h2>Recetas y Costos</h2><small>Cafetería escolar · TESCo</small></div>
      <div class="rol"><div class="avatar">G</div>Gerente / Administrador</div>
    </header>
    <main class="contenido"><section class="tarjeta"><table><tr><th>Platillo</th><th>Costo</th><th>Precio de venta</th></tr><tr class="seleccionada"><td>Latte</td><td>$12</td><td>$30</td></tr></table><p class="filtros">La fila resaltada es la seleccionada.</p><div class="acciones"><a class="btn" href="098-nueva-receta.php">Nueva receta</a><a class="btn-secundario" href="098-nueva-receta.php">Editar</a><a class="btn-secundario" href="104-insumos-faltantes.php">Insumos faltantes</a><a class="btn-secundario" href="121-margenes-de-seguridad.php">Configurar márgenes de seguridad</a></div></section></main>
    <footer class="pie">INTERFAZ 097 · R15, R17 R15 FN 6–7 · R17 FN 6–7</footer>
  </div>
</div>
<script src="../estilos/js/emergentes.js"></script>
</body>
</html>
