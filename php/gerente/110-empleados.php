<?php
// CafeTech - Empleados (Gerente / Administrador)
// Interfaz del prototipo en PHP: HTML aqui, estilos en estilos/css y JS en estilos/js.
// Solo es la interfaz: no tiene funcion ni conexion a base de datos.
?>
<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>CafeTech - Empleados</title>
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
      <div><h2>Empleados</h2><small>Cafetería escolar · TESCo</small></div>
      <div class="rol"><div class="avatar">G</div>Gerente / Administrador</div>
    </header>
    <main class="contenido"><section class="tarjeta"><table><tr><th>Nombre</th><th>Puesto</th><th>Usuario</th><th>Rol</th><th>Estado</th></tr><tr class="seleccionada"><td>López Ruiz Ana</td><td>Cajero</td><td>ana01</td><td>Cajero</td><td><span class="estado activo">Activo</span></td></tr></table><p class="filtros">La fila resaltada es la seleccionada.</p><div class="acciones"><a class="btn" href="085-registro-de-empleados.php">Modificar</a><a class="btn-rojo" href="#" data-abrir-modal="modal-116">Eliminar</a><a class="btn-secundario" href="113-roles-y-permisos.php">Asignar roles y permisos</a></div></section></main>
    <footer class="pie">INTERFAZ 110 · R16 FN 7–9</footer>
  </div>
</div>
<div class="modal-fondo" id="modal-116"><section class="aviso">
      <div class="circulo alerta">?</div>
      <h3>¿Desea eliminar este empleado?</h3>
      
      <div class="botones"><a class="btn" href="#" data-abrir-modal="modal-117">Confirmar</a><a class="btn-secundario" href="110-empleados.php">Cancelar</a></div>
    </section></div>

<div class="modal-fondo" id="modal-117"><section class="aviso"><div class="circulo exito">✓</div><h3>Empleado eliminado exitosamente</h3><div class="botones"><a class="btn" href="110-empleados.php">Aceptar</a></div></section></div>
<script src="../estilos/js/emergentes.js"></script>
</body>
</html>
