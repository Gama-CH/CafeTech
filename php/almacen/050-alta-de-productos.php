<?php
// CafeTech - Alta de Productos (Almacen y cocina)
// Interfaz del prototipo en PHP: HTML aqui, estilos en estilos/css y JS en estilos/js.
// Solo es la interfaz: no tiene funcion ni conexion a base de datos.
?>
<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>CafeTech - Alta de Productos</title>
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
      <a href="050-alta-de-productos.php" class="activo">Registrar productos</a>
      <a href="054-recepcion-de-mercancia.php">Entrada de mercancía</a>
      <a href="057-catalogo-de-insumos.php">Catálogo de insumos</a>
      <a href="045-mermas-y-desperdicios.php">Consultar mermas</a>
    </nav>
    <a class="cerrar" href="../index.php">Cerrar sesión</a>
  </aside>
  <div class="principal">
    <header class="encabezado">
      <div><h2>Alta de Productos</h2><small>Cafetería escolar · TESCo</small></div>
      <div class="rol"><div class="avatar">A</div>Almacén y cocina</div>
    </header>
    <main class="contenido"><section class="tarjeta"><div class="fila"><div class="campo"><label>Nombre</label><input type="text" value="Leche"></div><div class="campo"><label>Categoría</label><input type="text" value="Lácteos"></div></div><div class="fila"><div class="campo"><label>Unidad de medida</label><input type="text" value="Litro"></div><div class="campo"><label>Costo</label><input type="text" value="$25"></div></div><div class="fila"><div class="campo"><label>Stock mínimo</label><input type="text" value="3"></div><div class="campo"><label>Fecha de caducidad</label><input type="text" value="15/12/2026"></div></div><a class="btn" href="#" data-abrir-modal="modal-051">Registrar</a></section></main>
    <footer class="pie">INTERFAZ 050 · R9 FN 6–9</footer>
  </div>
</div>
<div class="modal-fondo" id="modal-051"><section class="aviso">
      <div class="circulo exito">✓</div>
      <h3>Registro exitoso</h3>
      
      <div class="botones"><a class="btn" href="006-panel-de-inicio.php">Aceptar</a></div>
    </section></div>

<script src="../estilos/js/emergentes.js"></script>
</body>
</html>
