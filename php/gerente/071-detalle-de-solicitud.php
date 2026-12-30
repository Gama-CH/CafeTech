<?php
// CafeTech - Detalle de Solicitud (Gerente / Administrador)
// Interfaz del prototipo pasada a PHP (HTML5 + CSS + JS en este mismo archivo).
// Solo es la interfaz: no tiene funcion ni conexion a base de datos.
?>
<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>CafeTech - Detalle de Solicitud</title>
<style>
*{margin:0;padding:0;box-sizing:border-box;font-family:Arial,Helvetica,sans-serif}
body{background:#eef1f6;color:#16233a;min-height:100vh}
a{text-decoration:none}
/* ===== Acceso ===== */
.acceso{display:flex;min-height:100vh}
.acceso-izq{width:41.6%;background:#173a63;color:#fff;padding:56px 48px;position:relative;overflow:hidden}
.acceso-izq::before,.acceso-izq::after{content:"";position:absolute;border-radius:50%;background:rgba(255,255,255,.06)}
.acceso-izq::before{width:340px;height:340px;top:-120px;right:-110px}
.acceso-izq::after{width:300px;height:300px;bottom:-140px;left:-120px}
.logo{display:flex;align-items:center;gap:10px;position:relative;z-index:1}
.logo .ct{background:#f5a800;color:#173a63;font-weight:bold;font-size:13px;width:32px;height:32px;border-radius:9px;display:flex;align-items:center;justify-content:center}
.logo span{font-size:20px;font-weight:bold;color:#fff}
.acceso-izq h1{font-size:34px;line-height:1.25;margin-top:120px;position:relative;z-index:1}
.acceso-izq h1 em{font-style:normal;color:#f5a800;display:block}
.acceso-izq .sub{margin-top:18px;font-size:13px;color:#c7d3e6;position:relative;z-index:1}
.acceso-izq .escuela{position:absolute;bottom:34px;left:48px;font-size:11px;color:#c7d3e6;z-index:1}
.acceso-der{flex:1;display:flex;align-items:center;justify-content:center;padding:32px;position:relative}
.tarjeta-acceso{background:#fff;border-radius:16px;box-shadow:0 3px 0 #dde3ec;width:100%;max-width:380px;padding:30px 30px 44px}
.tarjeta-acceso h2{font-size:22px;margin-bottom:6px}
.tarjeta-acceso p{font-size:12px;color:#7a8699;margin-bottom:26px}
.btn-grande{display:block;text-align:center;background:#1d3f68;color:#fff;font-weight:bold;font-size:14px;padding:14px;border-radius:24px;margin-top:44px;border:none;width:100%;cursor:pointer}
/* ===== Layout con menu lateral ===== */
.layout{display:flex;min-height:100vh}
.menu{width:210px;background:#0f2c4e;color:#c7d3e6;display:flex;flex-direction:column;padding:22px 12px;flex-shrink:0}
.menu nav{margin-top:26px;display:flex;flex-direction:column;gap:6px}
.menu nav a{color:#c7d3e6;font-size:12px;padding:9px 12px 9px 26px;border-radius:8px;position:relative}
.menu nav a::before{content:"";width:6px;height:6px;border-radius:50%;background:#8fa5c0;position:absolute;left:12px;top:50%;transform:translateY(-50%)}
.menu nav a.activo{background:#1d3f68;color:#fff;font-weight:bold;box-shadow:inset 3px 0 0 #f5a800}
.menu nav a.activo::before{background:#f5a800}
.menu .cerrar{margin-top:auto;color:#f5a800;font-size:12px;font-weight:bold;padding:8px 10px}
.principal{flex:1;display:flex;flex-direction:column;min-width:0}
.encabezado{background:#fff;border-bottom:2px solid #f5a800;padding:14px 24px;display:flex;align-items:center;justify-content:space-between}
.encabezado h2{font-size:22px}
.encabezado small{color:#7a8699;font-size:11px}
.rol{background:#eef1f6;border-radius:20px;padding:6px 90px 6px 8px;font-size:11px;font-weight:bold;display:flex;align-items:center;gap:7px}
.rol .avatar{background:#1d3f68;color:#fff;width:20px;height:20px;border-radius:50%;display:flex;align-items:center;justify-content:center;font-size:10px}
.contenido{padding:16px 24px 8px;flex:1;display:flex;flex-direction:column}
.pie{text-align:right;font-size:9px;color:#9aa6b8;padding:4px 24px 8px;letter-spacing:.4px}
.tarjeta{background:#fff;border-radius:16px;box-shadow:0 3px 0 #dde3ec;padding:22px 24px;flex:1}
/* ===== Formularios ===== */
.campo{margin-bottom:18px}
.campo label{display:block;font-size:11px;font-weight:bold;color:#7a8699;margin-bottom:6px}
.campo input{width:100%;max-width:450px;background:#f7f9fc;border:1px solid #d7dee9;border-radius:9px;padding:9px 12px;font-size:13px;color:#16233a}
.campo.ancho input{max-width:none}
.fila{display:grid;grid-template-columns:1fr 1fr;gap:0 22px}
.fila .campo input{max-width:none}
.campo.error label{color:#c0392b}
.campo.error input{background:#fdecea;border-color:#c0392b}
.revisa{color:#c0392b;font-size:10px;font-weight:bold;margin-top:5px}
.banner-error{background:#fdecea;color:#c0392b;font-size:12px;font-weight:bold;border-radius:7px;padding:6px 12px;margin-bottom:10px}
.banner-aviso{background:#fdf3e0;color:#b97a06;font-size:12px;font-weight:bold;border-radius:7px;padding:6px 12px;margin-bottom:14px}
.chips{display:flex;gap:8px;flex-wrap:wrap}
.chip{border:1.5px solid #1d3f68;color:#1d3f68;background:#fff;font-size:11px;font-weight:bold;padding:7px 16px;border-radius:18px;cursor:pointer}
.chip.activo{background:#1d3f68;color:#fff}
.btn{display:inline-block;background:#1d3f68;color:#fff;font-weight:bold;font-size:13px;padding:11px 22px;border-radius:22px;border:none;cursor:pointer;margin-top:8px}
.btn-secundario{display:inline-block;background:#fff;color:#1d3f68;border:1.5px solid #1d3f68;font-weight:bold;font-size:13px;padding:10px 22px;border-radius:22px;cursor:pointer;margin-top:8px}
.btn-rojo{display:inline-block;background:#fff;color:#c0392b;border:1.5px solid #c0392b;font-weight:bold;font-size:13px;padding:10px 22px;border-radius:22px;cursor:pointer;margin-top:8px}
.nota{font-size:12px;color:#1d3f68;margin:14px 0 6px}
/* ===== Panel de inicio ===== */
.contenido h3{font-size:16px;margin:4px 0 16px}
.rejilla{display:grid;grid-template-columns:repeat(3,1fr);gap:16px}
.opcion{background:#fff;border-radius:16px;box-shadow:0 3px 0 #dde3ec;padding:18px;min-height:118px;display:flex;flex-direction:column}
.opcion .icono{width:38px;height:38px;border-radius:11px;display:flex;align-items:center;justify-content:center;font-weight:bold;font-size:16px;margin-bottom:14px}
.opcion .icono.ambar{background:#f5a800;color:#fff}
.opcion .icono.azul{background:#1d3f68;color:#fff}
.opcion strong{font-size:13px;color:#16233a}
.opcion .abrir{margin-top:auto;font-size:11px;font-weight:bold;color:#1d3f68}
/* ===== Nueva venta ===== */
.venta{display:grid;grid-template-columns:1.25fr 1fr;gap:16px;flex:1}
.venta .tarjeta h4{font-size:14px;margin-bottom:16px}
.productos{display:grid;grid-template-columns:1fr 1fr;gap:14px}
.producto{background:#f2f5fa;border:1px solid #d7dee9;border-radius:14px;padding:16px}
.producto strong{font-size:15px;display:block}
.producto .precio{color:#1d3f68;font-weight:bold;font-size:14px;margin:4px 0 22px}
.producto .btn{display:block;text-align:center;margin-top:0;padding:10px}
.linea-venta{display:flex;justify-content:space-between;align-items:center}
.linea-venta strong{font-size:13px}
.cantidad{display:flex;align-items:center;gap:12px;margin-top:8px}
.cantidad button{width:28px;height:28px;border-radius:50%;border:1.5px solid #1d3f68;background:#fff;color:#1d3f68;font-weight:bold;cursor:pointer}
.cantidad .quitar{margin-left:auto;color:#c0392b;font-size:12px;font-weight:bold}
hr{border:none;border-top:1px solid #d7dee9;margin:16px 0}
.total{display:flex;justify-content:space-between;align-items:center;margin-top:auto}
.total strong{font-size:15px}
.total .monto{font-size:24px;font-weight:bold;color:#1d3f68}
.columna{display:flex;flex-direction:column}
/* ===== Tablas ===== */
table{width:100%;border-collapse:collapse;font-size:12px}
th{background:#1d3f68;color:#fff;text-align:left;padding:11px 14px}
th:first-child{border-radius:9px 0 0 9px}
th:last-child{border-radius:0 9px 9px 0}
td{padding:11px 14px;border-bottom:1px solid #e3e9f2}
tr.seleccionada td{background:#fdf3d7;box-shadow:inset 4px 0 0 #f5a800}
.disponible{color:#1e8449;font-weight:bold}
.acciones{display:flex;gap:12px;flex-wrap:wrap;margin-top:18px}
.acciones .btn,.acciones .btn-secundario,.acciones .btn-rojo{margin-top:0}
/* ===== Ticket y comanda ===== */
.ticket{display:grid;grid-template-columns:1fr 1fr;gap:16px;margin-bottom:8px}
.ticket .caja{border:1px solid #d7dee9;border-radius:14px;padding:18px;background:#f7f9fc}
.ticket h4{font-size:14px;margin-bottom:12px}
.ticket p{font-size:13px;margin-bottom:8px;color:#33415c}
/* ===== Ventana de aviso (exito / error) ===== */
.fondo-aviso{background:#cfd6e2;flex:1;display:flex;align-items:center;justify-content:center;padding:24px}
.aviso{background:#fff;border-radius:16px;box-shadow:0 3px 0 #b9c2d2;width:100%;max-width:420px;min-height:300px;padding:34px 30px 30px;text-align:center;display:flex;flex-direction:column;align-items:center}
.aviso .circulo{width:62px;height:62px;border-radius:50%;display:flex;align-items:center;justify-content:center;font-size:30px;font-weight:bold;color:#fff;margin-bottom:18px}
.aviso .circulo.exito{background:#1e8449}
.aviso .circulo.alerta{background:#f5a800}
.aviso h3{font-size:17px;margin-bottom:10px}
.aviso p{font-size:12px;color:#7a8699}
.aviso .botones{margin-top:auto;display:flex;gap:12px;flex-wrap:wrap;justify-content:center}
.aviso .ver-roles{display:flex;justify-content:space-between;width:100%;margin-top:16px}
.aviso .ver-roles a{font-size:10px;font-weight:bold;color:#1d3f68}

.estado{display:inline-block;font-size:11px;font-weight:bold;padding:4px 12px;border-radius:14px}
.estado.critico{background:#fdecea;color:#c0392b}
.estado.caducar{background:#fdf3e0;color:#b97a06}
.estado.activo{background:#e8f6ee;color:#1e8449}
.total-reporte{font-size:14px;font-weight:bold;color:#1d3f68;margin:16px 0 6px}
.filtros{font-size:11px;color:#7a8699;margin-top:12px}

.rejilla-4{display:grid;grid-template-columns:repeat(4,1fr);gap:16px}
.estado.pendiente{background:#fdf3e0;color:#b97a06}
.estado.faltante{background:#fdecea;color:#c0392b}

/* ===== Ventana emergente de aviso ===== */
.modal-fondo{display:none;position:fixed;inset:0;background:rgba(90,105,130,.55);z-index:50;align-items:center;justify-content:center;padding:24px}
.modal-fondo.abierto{display:flex}
.modal-fondo .aviso{min-height:0;max-width:420px}
</style>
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
<script>
// Solo comportamiento visual de la interfaz (sin funcion de sistema):
// marca la opcion elegida en los grupos de botones tipo chip.
document.querySelectorAll('.chips').forEach(function(grupo){
  grupo.querySelectorAll('.chip').forEach(function(chip){
    chip.addEventListener('click', function(){
      grupo.querySelectorAll('.chip').forEach(function(c){ c.classList.remove('activo'); });
      chip.classList.add('activo');
    });
  });
});
// Botones + y - de cantidad en la venta actual (solo cambia el numero en pantalla).
var menos = document.getElementById('btn-menos');
var mas = document.getElementById('btn-mas');
var cantidad = document.getElementById('cantidad');
if (menos && mas && cantidad) {
  menos.addEventListener('click', function(){
    var n = parseInt(cantidad.textContent, 10);
    if (n > 1) cantidad.textContent = n - 1;
  });
  mas.addEventListener('click', function(){
    cantidad.textContent = parseInt(cantidad.textContent, 10) + 1;
  });
}
</script>
<div class="modal-fondo" id="modal-072"><section class="aviso">
      <div class="circulo exito">✓</div>
      <h3>Solicitud autorizada</h3>
      
      <div class="botones"><a class="btn" href="070-centro-de-autorizaciones.php">Aceptar</a></div>
    </section></div>

<div class="modal-fondo" id="modal-074"><section class="aviso"><div class="circulo exito">✓</div><h3>Solicitud rechazada</h3><p>La venta no sufre cambios.</p><div class="botones"><a class="btn" href="070-centro-de-autorizaciones.php">Aceptar</a></div></section></div>
<script>
// Ventanas emergentes: los mensajes de aviso se muestran sobre la misma
// pantalla, sin abrir otra pagina.
document.querySelectorAll('[data-abrir-modal]').forEach(function(boton){
  boton.addEventListener('click', function(e){
    e.preventDefault();
    var modal = document.getElementById(boton.getAttribute('data-abrir-modal'));
    if (modal) modal.classList.add('abierto');
  });
});
document.querySelectorAll('.modal-fondo').forEach(function(modal){
  modal.addEventListener('click', function(e){
    if (e.target === modal) modal.classList.remove('abierto');
  });
});
</script>

<script>
// Alertas de error en la misma ventana: si un campo va vacio, sin llenar
// (Escribir...) o con monto negativo, sale la ventana emergente de error
// en vez de avanzar a otra pantalla.
(function(){
  var fondo = document.createElement('div');
  fondo.className = 'modal-fondo';
  fondo.id = 'modal-error';
  fondo.innerHTML = '<section class="aviso">' +
    '<div class="circulo alerta">!</div>' +
    '<h3 id="modal-error-titulo">Datos incorrectos o incompletos</h3>' +
    '<p>Se marcan los campos faltantes.</p>' +
    '<div class="botones"><a class="btn" href="#" id="modal-error-cerrar">Corregir datos</a></div>' +
    '</section>';
  document.body.appendChild(fondo);
  fondo.addEventListener('click', function(e){
    if (e.target === fondo) fondo.classList.remove('abierto');
  });
  document.getElementById('modal-error-cerrar').addEventListener('click', function(e){
    e.preventDefault();
    fondo.classList.remove('abierto');
  });
  function hayError(){
    var campos = document.querySelectorAll('.tarjeta input, .tarjeta-acceso input');
    for (var i = 0; i < campos.length; i++) {
      var valor = campos[i].value.trim();
      if (valor === '' || valor === 'Escribir…' || /^\-\d/.test(valor)) return true;
    }
    return false;
  }
  document.querySelectorAll('a.btn, a.btn-grande').forEach(function(boton){
    boton.addEventListener('click', function(e){
      if (hayError()) {
        e.preventDefault();
        e.stopImmediatePropagation();
        document.querySelectorAll('.modal-fondo.abierto').forEach(function(m){
          m.classList.remove('abierto');
        });
        fondo.classList.add('abierto');
      }
    }, true);
  });
})();
</script>
</body>
</html>
