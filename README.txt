Hosting Sales MVP
=================

Contenido del paquete:
- install.sql  -> script SQL para crear la base de datos y datos iniciales
- db.php       -> conexión MySQL (configura credenciales)
- index.php    -> landing y catálogo de planes
- register.php, login.php, logout.php -> gestión de usuarios
- add_to_cart.php, cart.php, checkout.php -> carrito y checkout (dummy -> redirige a Discord)
- ticket.php   -> crear tickets de soporte (usuarios)
- admin/       -> panel de administración (login + panel)
- style.css    -> estilos

Credenciales por defecto:
- Admin: admin@admin.com  | contraseña: admin123
  (La contraseña del admin está hasheada en el SQL: admin123)

Instalación rápida:
1. Importa install.sql en tu phpMyAdmin (o ejecuta en MySQL)
2. Configura db.php con credenciales de tu servidor MySQL
3. Sube todos los archivos a tu hosting (carpeta pública)
4. Accede a index.php para ver sitio y admin/login.php para panel admin

Notas:
- Checkout es de ejemplo: redirige a Discord. Integra pasarela (Stripe/PayPal) en checkout.php para pagos reales.
- Este es un MVP: puedes pedir mejoras (estética, seguridad, validaciones, emails, backups).
