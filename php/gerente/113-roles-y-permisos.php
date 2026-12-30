<?php
// CafeTech - Roles y Permisos (Gerente / Administrador)
// Interfaz del prototipo en PHP: HTML aqui, estilos en estilos/css y JS en estilos/js.
// Solo es la interfaz: no tiene funcion ni conexion a base de datos.
?>
<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>CafeTech - Roles y Permisos</title>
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
      <a href="110-empleados.php" class="activo">Consultar empleados</a>
      <a href="090-bandeja-de-quejas-y-sugerencias.php">Quejas y sugerencias</a>
      <a href="097-recetas-y-costos.php">Recetas y costos</a>
      <a href="121-margenes-de-seguridad.php">Márgenes de seguridad</a>
      <a href="125-orden-de-compra-sugerida.php">Orden de compra</a>
    </nav>
    <a class="cerrar" href="../index.php">Cerrar sesión</a>
  </aside>
  <div class="principal">
    <header class="encabezado">
      <div><h2>Roles y Permisos</h2><small>Cafetería escolar · TESCo</small></div>
      <div class="rol"><div class="avatar">G</div>Gerente / Administrador</div>
    </header>
    <main class="contenido"><section class="tarjeta"><div class="campo"><label>Empleado</label><input type="text" value="López Ruiz Ana"></div><div class="campo"><label>Rol</label><div class="chips"><button type="button" class="chip activo">Cajero</button><button type="button" class="chip">Almacén y cocina</button><button type="button" class="chip">Gerente</button></div></div><div class="campo"><label>Permisos</label><div class="chips"><button type="button" class="chip activo">Ventas</button><button type="button" class="chip">Caja</button><button type="button" class="chip">Quejas</button></div></div><a class="btn" href="#" data-abrir-modal="modal-114">Guardar</a></section></main>
    <footer class="pie">INTERFAZ 113 · R16 FN 12–13</footer>
  </div>
</div>
<div class="modal-fondo" id="modal-114"><section class="aviso">
      <div class="circulo exito">✓</div>
      <h3>Rol asignado exitosamente</h3>
      
      <div class="botones"><a class="btn" href="110-empleados.php">Aceptar</a></div>
    </section></div>

<script src="../estilos/js/emergentes.js"></script>
</body>
</html>
