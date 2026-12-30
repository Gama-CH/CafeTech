<?php
// CafeTech - Alertas de Inventario (Almacen y cocina)
// Interfaz del prototipo en PHP: HTML aqui, estilos en estilos/css y JS en estilos/js.
// Solo es la interfaz: no tiene funcion ni conexion a base de datos.
?>
<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>CafeTech - Alertas de Inventario</title>
<link rel="stylesheet" href="../estilos/css/estilos.css">
</head>
<body>
<div class="layout">
  <aside class="menu">
    <div class="logo"><div class="ct">CT</div><span>CafeTech</span></div>
    <nav>
      <a href="006-panel-de-inicio.php">Inicio</a>
      <a href="039-registro-de-mermas.php">Registrar mermas</a>
      <a href="043-alertas-de-inventario.php" class="activo">Alertas de inventario</a>
      <a href="050-alta-de-productos.php">Registrar productos</a>
      <a href="054-recepcion-de-mercancia.php">Entrada de mercancía</a>
      <a href="057-catalogo-de-insumos.php">Catálogo de insumos</a>
      <a href="045-mermas-y-desperdicios.php">Consultar mermas</a>
    </nav>
    <a class="cerrar" href="../index.php">Cerrar sesión</a>
  </aside>
  <div class="principal">
    <header class="encabezado">
      <div><h2>Alertas de Inventario</h2><small>Cafetería escolar · TESCo</small></div>
      <div class="rol"><div class="avatar">A</div>Almacén y cocina</div>
    </header>
    <main class="contenido"><section class="tarjeta"><table><tr><th>Insumo</th><th>Cantidad</th><th>Caducidad</th><th>Estado</th></tr><tr><td>Leche</td><td>2 L</td><td>15/12/2026</td><td><span class="estado critico">Stock crítico</span></td></tr><tr><td>Pan</td><td>8 pzas</td><td>15/12/2026</td><td><span class="estado caducar">Próximo a caducar</span></td></tr></table><div class="acciones"><a class="btn" href="006-panel-de-inicio.php">Volver</a></div></section></main>
    <footer class="pie">INTERFAZ 043 · R7 FN 10–11</footer>
  </div>
</div>
<script src="../estilos/js/emergentes.js"></script>
</body>
</html>
