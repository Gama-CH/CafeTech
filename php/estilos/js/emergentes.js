// CafeTech - ventanas emergentes, alertas de error y botones de opcion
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
