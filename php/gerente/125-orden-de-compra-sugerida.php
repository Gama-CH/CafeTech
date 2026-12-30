<?php
// CafeTech - Orden de Compra Sugerida (Gerente / Administrador)
// Interfaz del prototipo en PHP: HTML aqui, estilos en estilos/css y JS en estilos/js.
// Solo es la interfaz: no tiene funcion ni conexion a base de datos.
?>
<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>CafeTech - Orden de Compra Sugerida</title>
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
      <a href="097-recetas-y-costos.php">Recetas y costos</a>
      <a href="121-margenes-de-seguridad.php">Márgenes de seguridad</a>
      <a href="125-orden-de-compra-sugerida.php" class="activo">Orden de compra</a>
    </nav>
    <a class="cerrar" href="../index.php">Cerrar sesión</a>
  </aside>
  <div class="principal">
    <header class="encabezado">
      <div><h2>Orden de Compra Sugerida</h2><small>Cafetería escolar · TESCo</small></div>
      <div class="rol"><div class="avatar">G</div>Gerente / Administrador</div>
    </header>
    <main class="contenido"><section class="tarjeta"><table><tr><th>Proveedor</th><th>Insumo</th><th>Cantidad</th><th>Costo estimado</th></tr><tr class="seleccionada"><td>Distribuidora escolar</td><td>Leche</td><td>8L</td><td>$200</td></tr></table><p class="filtros">Cantidad ilustrativa: la regla de cálculo no se especifica en el flujo.</p><div class="acciones"><a class="btn" href="#" data-abrir-modal="modal-126">Confirmar</a></div></section></main>
    <footer class="pie">INTERFAZ 125 · R17 FN 11–14</footer>
  </div>
</div>
<div class="modal-fondo" id="modal-126"><section class="aviso">
      <div class="circulo exito">✓</div>
      <h3>Orden de compra generada exitosamente</h3>
      
      <div class="botones"><a class="btn" href="007-panel-de-inicio.php">Aceptar</a></div>
    </section></div>

<script src="../estilos/js/emergentes.js"></script>
</body>
</html>
