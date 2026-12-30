<?php
// CafeTech - Edición de Merma (Almacen y cocina)
// Interfaz del prototipo en PHP: HTML aqui, estilos en estilos/css y JS en estilos/js.
// Solo es la interfaz: no tiene funcion ni conexion a base de datos.
?>
<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>CafeTech - Edición de Merma</title>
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
      <div><h2>Edición de Merma</h2><small>Cafetería escolar · TESCo</small></div>
      <div class="rol"><div class="avatar">A</div>Almacén y cocina</div>
    </header>
    <main class="contenido"><section class="tarjeta"><div class="fila"><div class="campo"><label>Insumo</label><input type="text" value="Leche"></div><div class="campo"><label>Cantidad</label><input type="text" value="1L"></div></div><div class="fila"><div class="campo"><label>Motivo</label><div class="chips"><button type="button" class="chip activo">Caducidad</button><button type="button" class="chip">Derrame</button><button type="button" class="chip">Preparación</button></div></div><div class="campo"><label>Observaciones</label><input type="text" value="Envase dañado"></div></div><a class="btn" href="#" data-abrir-modal="modal-047">Guardar</a></section></main>
    <footer class="pie">INTERFAZ 046 · R8 FN 12–13</footer>
  </div>
</div>
<div class="modal-fondo" id="modal-047"><section class="aviso">
      <div class="circulo exito">✓</div>
      <h3>Merma modificada exitosamente</h3>
      <p>Se recalcula el inventario y se regresa a Mermas y Desperdicios.</p>
      <div class="botones"><a class="btn" href="045-mermas-y-desperdicios.php">Aceptar</a></div>
    </section></div>

<script src="../estilos/js/emergentes.js"></script>
</body>
</html>
