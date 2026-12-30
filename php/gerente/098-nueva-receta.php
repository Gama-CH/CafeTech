<?php
// CafeTech - Nueva Receta (Gerente / Administrador)
// Interfaz del prototipo en PHP: HTML aqui, estilos en estilos/css y JS en estilos/js.
// Solo es la interfaz: no tiene funcion ni conexion a base de datos.
?>
<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>CafeTech - Nueva Receta</title>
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
      <div><h2>Nueva Receta</h2><small>Cafetería escolar · TESCo</small></div>
      <div class="rol"><div class="avatar">G</div>Gerente / Administrador</div>
    </header>
    <main class="contenido"><section class="tarjeta"><div class="fila"><div class="campo"><label>Nombre del platillo</label><input type="text" value="Latte"></div><div class="campo"><label>Ingrediente 1 · cantidad</label><input type="text" value="Leche · 0.2 L"></div></div><div class="fila"><div class="campo"><label>Ingrediente 2 · cantidad</label><input type="text" value="Café · 0.02 kg"></div><div class="campo"><label>Precio de venta</label><input type="text" value="$30"></div></div><div class="campo"><label>Costo calculado</label><input type="text" value="$12"></div><div class="acciones"><a class="btn" href="#" data-abrir-modal="modal-099">Guardar</a><a class="btn-secundario" href="102-alta-de-insumo-faltante.php">Registrar insumo faltante</a></div></section></main>
    <footer class="pie">INTERFAZ 098 · R15 FN 8–11</footer>
  </div>
</div>
<div class="modal-fondo" id="modal-099"><section class="aviso">
      <div class="circulo exito">✓</div>
      <h3>Receta registrada exitosamente</h3>
      
      <div class="botones"><a class="btn" href="097-recetas-y-costos.php">Aceptar</a></div>
    </section></div>

<script src="../estilos/js/emergentes.js"></script>
</body>
</html>
