<?php
// CafeTech - Alta de Proveedor (Gerente / Administrador)
// Interfaz del prototipo en PHP: HTML aqui, estilos en estilos/css y JS en estilos/js.
// Solo es la interfaz: no tiene funcion ni conexion a base de datos.
?>
<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>CafeTech - Alta de Proveedor</title>
<link rel="stylesheet" href="../estilos/css/estilos.css">
</head>
<body>
<div class="layout">
  <aside class="menu">
    <div class="logo"><div class="ct">CT</div><span>CafeTech</span></div>
    <nav>
      <a href="007-panel-de-inicio.php">Inicio</a>
      <a href="070-centro-de-autorizaciones.php">Autorizaciones</a>
      <a href="076-proveedores.php" class="activo">Gestionar proveedores</a>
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
      <div><h2>Alta de Proveedor</h2><small>Cafetería escolar · TESCo</small></div>
      <div class="rol"><div class="avatar">G</div>Gerente / Administrador</div>
    </header>
    <main class="contenido"><section class="tarjeta"><div class="fila"><div class="campo"><label>Nombre</label><input type="text" value="Distribuidora escolar"></div><div class="campo"><label>Contacto</label><input type="text" value="Ana López"></div></div><div class="fila"><div class="campo"><label>Teléfono</label><input type="text" value="5512345678"></div><div class="campo"><label>Correo electrónico</label><input type="text" value="contacto@ejemplo.mx"></div></div><div class="campo"><label>Dirección</label><input type="text" value="Calle 1"></div><a class="btn" href="#" data-abrir-modal="modal-078">Registrar</a></section></main>
    <footer class="pie">INTERFAZ 077 · R12 FN 12–13</footer>
  </div>
</div>
<div class="modal-fondo" id="modal-078"><section class="aviso">
      <div class="circulo exito">✓</div>
      <h3>Proveedor registrado exitosamente</h3>
      
      <div class="botones"><a class="btn" href="076-proveedores.php">Aceptar</a></div>
    </section></div>

<script src="../estilos/js/emergentes.js"></script>
</body>
</html>
