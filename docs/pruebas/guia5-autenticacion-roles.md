# Pruebas de autenticación y roles (Guía 05)

Fecha: 03/12/2026 · Responsable: Angel Santa Cruz

| Caso | Descripción | Resultado | Observación |
| :--- | :--- | :---: | :--- |
| CP01 | Ingresar como admin (`admin@huellasvida.test`) con los datos correctos | OK | Inicio con «Administrador · Administrador» y botón Salir |
| CP02 | Contraseña equivocada | OK | «Correo o contraseña incorrectos.» y conserva el correo |
| CP03 | Correo que no existe | OK | Mismo mensaje genérico que CP02 |
| CP04 | Enviar el formulario vacío | OK | Muestra mensajes de campo obligatorio |
| CP05 | Seis intentos fallidos seguidos | OK | Responde 429 Too Many Requests |
| CP06 | Sin sesión, abrir `/propietarios` | OK | Redirige a `/login` y, al ingresar, vuelve a `/propietarios` |
| CP07 | Con sesión, abrir `/login` | OK | Redirige al inicio |
| CP08 | Pulsar Salir y luego abrir `/propietarios` | OK | Pide iniciar sesión nuevamente |
| CP09 | Recepción: registrar un propietario | OK | Se registra correctamente con aviso |
| CP10 | Recepción: abrir `/veterinarios` y `/usuarios` | OK | Responde 403 Acceso denegado en ambas |
| CP11 | Recepción: ficha de propietario | OK | Ve Editar, sin botón Eliminar |
| CP12 | Veterinario: abrir `/propietarios` y una ficha | OK | Solo lectura, sin Registrar, Editar ni Eliminar |
| CP13 | Veterinario: escribir `/propietarios/create` | OK | Responde 403 Acceso denegado |
| CP14 | Admin: eliminar un propietario sin mascotas/citas | OK | Se elimina correctamente |
| CP15 | Admin: crear usuario con clave de 3 caracteres | OK | Valida «La contraseña debe tener al menos 8 caracteres.» |
| CP16 | Admin: crear usuario y entrar con él | OK | Ingresa y ve solo los módulos de su rol |
| CP17 | Admin: editar un usuario sin escribir clave | OK | Conserva la contraseña anterior |
| CP18 | Admin: intentar cambiar su propio rol o eliminarse | OK | Error «No puedes cambiar tu propio rol.» / sin botón Eliminar |
| CP19 | `php artisan route:list -v --path=propietarios` | OK | `RolMiddleware` configurado según la matriz de seguridad |