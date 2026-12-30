<?php
// CafeTech - Panel de Inicio (Gerente / Administrador)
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
      <a href="007-panel-de-inicio.php" class="activo">Inicio</a>
      <a href="070-centro-de-autorizaciones.php">Autorizaciones</a>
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
      <div><h2>Panel de Inicio</h2><small>Cafetería escolar · TESCo</small></div>
      <div class="rol"><div class="avatar">G</div>Gerente / Administrador</div>
    </header>
    <main class="contenido"><h3>¿Qué quieres hacer hoy?</h3><div class="rejilla-4"><a class="opcion" href="070-centro-de-autorizaciones.php"><div class="icono ambar">A</div><strong>Autorizaciones</strong><span class="abrir">Abrir ›</span></a><a class="opcion" href="076-proveedores.php"><div class="icono azul">G</div><strong>Gestionar proveedores</strong><span class="abrir">Abrir ›</span></a><a class="opcion" href="085-registro-de-empleados.php"><div class="icono ambar">R</div><strong>Registrar empleados</strong><span class="abrir">Abrir ›</span></a><a class="opcion" href="110-empleados.php"><div class="icono azul">C</div><strong>Consultar empleados</strong><span class="abrir">Abrir ›</span></a><a class="opcion" href="090-bandeja-de-quejas-y-sugerencias.php"><div class="icono ambar">Q</div><strong>Quejas y sugerencias</strong><span class="abrir">Abrir ›</span></a><a class="opcion" href="097-recetas-y-costos.php"><div class="icono azul">R</div><strong>Recetas y costos</strong><span class="abrir">Abrir ›</span></a><a class="opcion" href="121-margenes-de-seguridad.php"><div class="icono ambar">M</div><strong>Márgenes de seguridad</strong><span class="abrir">Abrir ›</span></a><a class="opcion" href="125-orden-de-compra-sugerida.php"><div class="icono azul">O</div><strong>Orden de compra</strong><span class="abrir">Abrir ›</span></a></div></main>
    <footer class="pie">INTERFAZ 007 · R12–R17 FN 5</footer>
  </div>
</div>
<script src="../estilos/js/emergentes.js"></script>
</body>
</html>
