<?php
// CafeTech - Acceso al Sistema
// Interfaz del prototipo en PHP: HTML aqui, estilos en estilos/css y JS en estilos/js.
// Solo es la interfaz: no tiene funcion ni conexion a base de datos.
?>
<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>CafeTech - Acceso al Sistema</title>
<link rel="stylesheet" href="estilos/css/estilos.css">
</head>
<body>
<div class="acceso">
  <section class="acceso-izq">
    <div class="logo"><div class="ct">CT</div><span>CafeTech</span></div>
    <h1>Tu cafetería,<em>bajo control.</em></h1>
    <p class="sub">Ventas · Inventario · Administración</p>
    <p class="escuela">Tecnológico de Estudios Superiores de Coacalco</p>
  </section>
  <section class="acceso-der"><form class="tarjeta-acceso">
      <h2>Acceso al Sistema</h2>
      <p>Ingresa tus credenciales para continuar</p>
      <div class="campo ancho"><label>Usuario</label><input type="text" placeholder="Escribe tu usuario"></div>
      <div class="campo ancho"><label>Contraseña</label><input type="password" placeholder="Escribe tu contraseña"></div>
      <a class="btn-grande" href="#" data-abrir-modal="modal-004">Iniciar sesión</a>
    </form></section>
</div>

<div class="modal-fondo" id="modal-004"><section class="aviso">
      <div class="circulo exito">✓</div>
      <h3>Bienvenido</h3>
      
      <div class="botones"><a class="btn" href="cajero/005-panel-de-inicio.php">Continuar</a></div>
      <div class="ver-roles">
        <a href="cajero/005-panel-de-inicio.php">Ver Cajero ›</a>
        <a href="almacen/006-panel-de-inicio.php">Ver Almacén ›</a>
        <a href="gerente/007-panel-de-inicio.php">Ver Gerente ›</a>
      </div>
    </section></div>

<script src="estilos/js/emergentes.js"></script>
</body>
</html>
