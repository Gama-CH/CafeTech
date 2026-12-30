<?php
// CafeTech - Catálogo de Insumos (Almacen y cocina)
// Interfaz del prototipo en PHP: HTML aqui, estilos en estilos/css y JS en estilos/js.
// Solo es la interfaz: no tiene funcion ni conexion a base de datos.
?>
<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>CafeTech - Catálogo de Insumos</title>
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
      <a href="057-catalogo-de-insumos.php" class="activo">Catálogo de insumos</a>
      <a href="045-mermas-y-desperdicios.php">Consultar mermas</a>
    </nav>
    <a class="cerrar" href="../index.php">Cerrar sesión</a>
  </aside>
  <div class="principal">
    <header class="encabezado">
      <div><h2>Catálogo de Insumos</h2><small>Cafetería escolar · TESCo</small></div>
      <div class="rol"><div class="avatar">A</div>Almacén y cocina</div>
    </header>
    <main class="contenido"><section class="tarjeta"><table><tr><th>Nombre</th><th>Categoría</th><th>Existencia</th><th>Costo</th><th>Estado</th></tr><tr class="seleccionada"><td>Leche</td><td>Lácteos</td><td>10 L</td><td>$25</td><td><span class="estado activo">Activo</span></td></tr><tr><td>Pan</td><td>Panadería</td><td>8 pzas</td><td>$5</td><td><span class="estado activo">Activo</span></td></tr></table><p class="filtros">La fila resaltada es la seleccionada.</p><div class="acciones"><a class="btn" href="058-edicion-de-producto.php">Modificar</a><a class="btn-rojo" href="#" data-abrir-modal="modal-060">Eliminar / Desactivar</a><a class="btn-secundario" href="064-reporte-de-inventario-valorizado.php">Generar reporte de inventario valorizado</a></div></section></main>
    <footer class="pie">INTERFAZ 057 · R10 FN 7–9</footer>
  </div>
</div>
<div class="modal-fondo" id="modal-060"><section class="aviso">
      <div class="circulo alerta">?</div>
      <h3>¿Desea desactivar este producto?</h3>
      
      <div class="botones"><a class="btn" href="#" data-abrir-modal="modal-061">Confirmar</a><a class="btn-secundario" href="057-catalogo-de-insumos.php">Cancelar</a></div>
    </section></div>

<div class="modal-fondo" id="modal-061"><section class="aviso"><div class="circulo exito">✓</div><h3>Producto desactivado exitosamente</h3><div class="botones"><a class="btn" href="057-catalogo-de-insumos.php">Aceptar</a></div></section></div>
<script src="../estilos/js/emergentes.js"></script>
</body>
</html>
