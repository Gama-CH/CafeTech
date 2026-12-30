# CafeTech · Acceso y roles en PHP

Proyecto unido: el **acceso al sistema** está en la raíz y cada rol en
su carpeta. Al iniciar sesión sale la ventana emergente de bienvenida
y ahí eliges el rol: **Ver Cajero**, **Ver Almacén** o **Ver Gerente**.
«Cerrar sesión» en cualquier rol regresa al acceso.

Los mensajes de aviso (éxitos, alertas y confirmaciones) **no son
interfaces aparte**: son ventanas emergentes sobre la misma pantalla.
Por eso ya no son 128 archivos, quedan solo las pantallas reales:

- `index.php` / `001-acceso-al-sistema.php`: acceso al sistema.
- `cajero/`: 13 interfaces del cajero.
- `almacen/`: 11 interfaces de almacén y cocina.
- `gerente/`: 16 interfaces del gerente / administrador.

Cada `.php` lleva su HTML5, CSS y JavaScript dentro del mismo archivo,
sin cambiar colores ni estructura y sin función de sistema (sin base
de datos): el acceso no valida usuario ni contraseña, solo navega.

## Cómo abrirlo

Copia la carpeta `cafetech-php` en `htdocs` de XAMPP y abre
`http://localhost/cafetech-php/`.

## Estructura de carpetas

```
cafetech-php/
├── index.php                  (acceso al sistema)
├── 001-acceso-al-sistema.php
├── cajero/                    (13 interfaces)
├── almacen/                   (11 interfaces)
├── gerente/                   (16 interfaces)
└── estilos/
    ├── css/
    │   └── estilos.css        (todos los estilos)
    └── js/
        └── emergentes.js      (ventanas emergentes y alertas)
```

Cada `.php` trae solo su HTML y enlaza el CSS y el JS de `estilos/`,
para que el código no se vea amontonado.
