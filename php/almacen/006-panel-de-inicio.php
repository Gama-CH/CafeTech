<?php
// CafeTech - Panel de Inicio (Almacen y cocina)
// Interfaz del prototipo en PHP: HTML aqui, estilos en estilos/css y JS en estilos/js.
// Solo es la interfaz: no tiene funcion ni conexion a base de datos.
?>
<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>CafeTech - Panel de Inicio</title>
<link rel="stylesheet" href="../estilos/css/estilos.css">
</head>
<body>
<div class="layout">
  <aside class="menu">
    <div class="logo"><div class="ct">CT</div><span>CafeTech</span></div>
    <nav>
      <a href="006-panel-de-inicio.php" class="activo">Inicio</a>
      <a href="039-registro-de-mermas.php">Registrar mermas</a>
      <a href="043-alertas-de-inventario.php">Alertas de inventario</a>
      <a href="050-alta-de-productos.php">Registrar productos</a>
      <a href="054-recepcion-de-mercancia.php">Entrada de mercancía</a>
      <a href="057-catalogo-de-insumos.php">Catálogo de insumos</a>
      <a href="045-mermas-y-desperdicios.php">Consultar mermas</a>
    </nav>
    <a class="cerrar" href="../index.php">Cerrar sesión</a>
  </aside>
  <div class="principal">
    <header class="encabezado">
      <div><h2>Panel de Inicio</h2><small>Cafetería escolar · TESCo</small></div>
      <div class="rol"><div class="avatar">A</div>Almacén y cocina</div>
    </header>
    <main class="contenido"><h3>¿Qué quieres hacer hoy?</h3><div class="rejilla"><a class="opcion" href="039-registro-de-mermas.php"><div class="icono ambar">R</div><strong>Registrar mermas</strong><span class="abrir">Abrir ›</span></a><a class="opcion" href="043-alertas-de-inventario.php"><div class="icono azul">A</div><strong>Alertas de inventario</strong><span class="abrir">Abrir ›</span></a><a class="opcion" href="050-alta-de-productos.php"><div class="icono ambar">R</div><strong>Registrar productos</strong><span class="abrir">Abrir ›</span></a><a class="opcion" href="054-recepcion-de-mercancia.php"><div class="icono azul">E</div><strong>Entrada de mercancía</strong><span class="abrir">Abrir ›</span></a><a class="opcion" href="057-catalogo-de-insumos.php"><div class="icono ambar">C</div><strong>Catálogo de insumos</strong><span class="abrir">Abrir ›</span></a><a class="opcion" href="045-mermas-y-desperdicios.php"><div class="icono azul">C</div><strong>Consultar mermas</strong><span class="abrir">Abrir ›</span></a></div></main>
    <footer class="pie">INTERFAZ 006 · R6–R11 FN 5</footer>
  </div>
</div>
<script src="../estilos/js/emergentes.js"></script>
</body>
</html>
