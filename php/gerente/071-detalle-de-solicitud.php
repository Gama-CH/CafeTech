<?php
// CafeTech - Detalle de Solicitud (Gerente / Administrador)
// Interfaz del prototipo en PHP: HTML aqui, estilos en estilos/css y JS en estilos/js.
// Solo es la interfaz: no tiene funcion ni conexion a base de datos.
?>
<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>CafeTech - Detalle de Solicitud</title>
<link rel="stylesheet" href="../estilos/css/estilos.css">
</head>
<body>
<div class="layout">
  <aside class="menu">
    <div class="logo"><div class="ct">CT</div><span>CafeTech</span></div>
    <nav>
      <a href="007-panel-de-inicio.php">Inicio</a>
      <a href="070-centro-de-autorizaciones.php" class="activo">Autorizaciones</a>
      <a href="076-proveedores.php">Gestionar proveedores</a>
      <a href="085-registro-de-empleados.php">Registrar empleados</a>
      <a href="110-empleados.php">Consultar empleados</a>
      <a href="090-bandeja-de-quejas-y-sugerencias.php">Quejas y sugerencias</a>
      <a href="097-recetas-y-costos.php">Recetas y costos</a>
      <a href="121-margenes-de-seguridad.php">Márgenes de seguridad</a>
      <a href="125-orden-de-compra-sugerida.php">Orden de compra</a>
    </nav>
    <a class="cerrar" href="../index.php">Cerrar sesión</a>
  </aside>
  <div class="principal">
    <header class="encabezado">
      <div><h2>Detalle de Solicitud</h2><small>Cafetería escolar · TESCo</small></div>
      <div class="rol"><div class="avatar">G</div>Gerente / Administrador</div>
    </header>
    <main class="contenido"><section class="tarjeta"><div class="fila"><div class="campo"><label>Folio</label><input type="text" value="V-001"></div><div class="campo"><label>Cajero</label><input type="text" value="cajero01"></div></div><div class="fila"><div class="campo"><label>Tipo</label><div class="chips"><button type="button" class="chip activo">Modificar</button><button type="button" class="chip">Cancelar</button></div></div><div class="campo"><label>Motivo</label><div class="chips"><button type="button" class="chip activo">Caducidad</button><button type="button" class="chip">Derrame</button><button type="button" class="chip">Preparación</button></div></div></div><div class="campo"><label>Venta</label><input type="text" value="2 Latte · $60"></div><div class="acciones"><a class="btn" href="#" data-abrir-modal="modal-072">Autorizar</a><a class="btn-rojo" href="#" data-abrir-modal="modal-073">Rechazar</a></div></section></main>
    <footer class="pie">INTERFAZ 071 · R12 FN 8–9</footer>
  </div>
</div>
<div class="modal-fondo" id="modal-072"><section class="aviso">
      <div class="circulo exito">✓</div>
      <h3>Solicitud autorizada</h3>
      
      <div class="botones"><a class="btn" href="070-centro-de-autorizaciones.php">Aceptar</a></div>
    </section></div>

<div class="modal-fondo" id="modal-074"><section class="aviso"><div class="circulo exito">✓</div><h3>Solicitud rechazada</h3><p>La venta no sufre cambios.</p><div class="botones"><a class="btn" href="070-centro-de-autorizaciones.php">Aceptar</a></div></section></div>
<script src="../estilos/js/emergentes.js"></script>
</body>
</html>
