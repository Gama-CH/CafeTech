<?php
// CafeTech - Reporte de Mermas Acumuladas (Almacen y cocina)
// Interfaz del prototipo en PHP: HTML aqui, estilos en estilos/css y JS en estilos/js.
// Solo es la interfaz: no tiene funcion ni conexion a base de datos.
?>
<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>CafeTech - Reporte de Mermas Acumuladas</title>
<link rel="stylesheet" href="../estilos/css/estilos.css">
</head>
<body>
<div class="layout">
  <aside class="menu">
    <div class="logo"><div class="ct">CT</div><span>CafeTech</span></div>
    <nav>
      <a href="006-panel-de-inicio.php">Inicio</a>
      <a href="039-registro-de-mermas.php">Registrar mermas</a>
      <a href="043-alertas-de-inventario.php">Alertas de inventario</a>
      <a href="050-alta-de-productos.php">Registrar productos</a>
      <a href="054-recepcion-de-mercancia.php">Entrada de mercancía</a>
      <a href="057-catalogo-de-insumos.php">Catálogo de insumos</a>
      <a href="045-mermas-y-desperdicios.php" class="activo">Consultar mermas</a>
    </nav>
    <a class="cerrar" href="../index.php">Cerrar sesión</a>
  </aside>
  <div class="principal">
    <header class="encabezado">
      <div><h2>Reporte de Mermas Acumuladas</h2><small>Cafetería escolar · TESCo</small></div>
      <div class="rol"><div class="avatar">A</div>Almacén y cocina</div>
    </header>
    <main class="contenido"><section class="tarjeta"><table><tr><th>Insumo</th><th>Motivo</th><th>Cantidad</th><th>Costo</th></tr><tr><td>Leche</td><td>Caducidad</td><td>1L</td><td>$25</td></tr></table><p class="total-reporte">Costo total de pérdidas: $25.00</p><div class="acciones"><a class="btn" href="045-mermas-y-desperdicios.php">Volver</a></div></section></main>
    <footer class="pie">INTERFAZ 067 · R11 FN 11–12</footer>
  </div>
</div>
<script src="../estilos/js/emergentes.js"></script>
</body>
</html>
