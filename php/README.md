# CafeTech · Acceso y roles en PHP

Proyecto unido: el **acceso al sistema** está en la raíz y cada rol en
su carpeta. Al iniciar sesión llegas a la pantalla de bienvenida (004)
y ahí eliges el rol: **Ver Cajero** abre el panel del cajero y
**Ver Almacén** el de almacén y cocina. «Cerrar sesión» en cualquier
rol regresa al acceso.

- `index.php` / `001`–`004`: acceso al sistema y bienvenido.
- `cajero/`: 32 interfaces del cajero (005, 008–038).
- `almacen/`: 32 interfaces de almacén y cocina (006, 039–069).
- `gerente/`: 60 interfaces del gerente / administrador (007, 070–128).

Cada `.php` lleva su HTML5, CSS y JavaScript dentro del mismo archivo,
sin cambiar colores ni estructura y sin función de sistema (sin base
de datos): el acceso no valida usuario ni contraseña, solo navega.

## Cómo abrirlo

Copia la carpeta `cafetech-php` en `htdocs` de XAMPP y abre
`http://localhost/cafetech-php/`.
