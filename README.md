# Sistema Web de Gestión de Citas e Historial Clínico — Huellas & Vida

Proyecto integrador de DSI406 Tecnología Backend (Laravel + PostgreSQL).

## Requisitos
- PHP 8.3 o superior con pdo_pgsql
- Composer 2 y PostgreSQL

## Instalación
1. `git clone https://github.com/asantacruz251ds27-sudo/huellas-vida.git`
2. `cd huellas-vida`
3. `composer install`
4. `copy .env.example .env` (y completar `DB_PASSWORD`)
5. `php artisan key:generate`
6. Crear la base de datos `huellas_vida` en PostgreSQL
7. `php artisan migrate`
8. `php artisan serve`

## Datos de prueba (Guía 02)

Comando para reconstruir y poblar la base de datos:

```bash
php artisan migrate:fresh --seed
```

| Usuario | Rol | Contraseña |
| :--- | :--- | :--- |
| `admin@huellasvida.test` | `administrador` | `password` |
| `veterinario@huellasvida.test` | `veterinario` | `password` |
| `recepcion@huellasvida.test` | `recepcion` | `password` |

### Reglas de negocio verificadas a nivel de base de datos
* **RN01 (DNI único):** Restricción `UNIQUE` en `propietarios.dni` y `veterinarios.dni` (`SQLSTATE[23505]`).
* **RF07 (Integridad referencial):** Llaves foráneas con `restrictOnDelete()` en `mascotas`, `citas` y `atenciones` (`SQLSTATE[23503]`).
* **RN05 (Una atención por cita):** Restricción `UNIQUE` en `atenciones.cita_id` (`SQLSTATE[23505]`).
* **RF12 (Estados válidos):** Restricción `CHECK` en `citas.estado` y `users.rol` (`SQLSTATE[23514]`).


## Autenticación y Roles (Guía 05)

### Cuentas de prueba
Todas las cuentas utilizan la contraseña **`password`**:

| Rol | Nombre | Correo electrónico |
| :--- | :--- | :--- |
| Administrador | Administrador | `admin@huellasvida.test` |
| Veterinario | Dra. Rosa Huamán | `veterinario@huellasvida.test` |
| Recepción | Recepción | `recepcion@huellasvida.test` |

### Matriz de permisos por rol

| Acción / Módulo | Administrador | Veterinario | Recepción |
| :--- | :---: | :---: | :---: |
| Iniciar y cerrar sesión (`RF01`) | ✔ | ✔ | ✔ |
| Gestionar Usuarios y Roles (`RF02`) | ✔ | ✖ | ✖ |
| Gestionar Veterinarios (CRUD + estado) | ✔ | ✖ | ✖ |
| Propietarios y Mascotas: Listar y Ver | ✔ | ✔ | ✔ |
| Propietarios y Mascotas: Registrar y Editar | ✔ | ✖ | ✔ |
| Propietarios y Mascotas: Eliminar | ✔ | ✖ | ✖ |
| Citas: Listar y Ver | ✔ | ✔ | ✔ |
| Citas: Registrar y Editar | ✔ | ✖ | ✔ |
| Atenciones clínicas: Listar y Ver | ✔ | ✔ | ✔ |
| Atenciones clínicas: Registrar y Editar | ✔ | ✔ | ✖ |





## Módulo Citas · Permisos y Reglas de Negocio

| Acción | Administrador | Veterinario | Recepción | RF / RN |
|--------|:-------------:|:-----------:|:---------:|---------|
| Ver citas (listado y ficha) | ✔ todas | ✔ solo las suyas | ✔ todas | RF13 |
| Programar y editar citas | ✔ | ✖ | ✔ | RF10, RN02–RN04, RN06 |
| Confirmar o cancelar | ✔ | ✔ solo las suyas | ✔ | RF12 |
| Consultar la agenda del día | ✔ cualquier veterinario | ✔ la suya | ✔ cualquier veterinario | RF13 |

### Reglas implementadas
- **RN02:** Duración fija de 30 minutos por cita en turnos de 08:00 a 11:30 y rechazo de cruces por veterinario y mascota (RF11).
- **RN03:** Solo se permiten citas en fechas y horas futuras (`America/Lima`).
- **RN04:** Solo veterinarios activos pueden recibir citas nuevas o reasignadas.
- **RN06:** Las citas atendidas o canceladas quedan bloqueadas para edición y cambios de estado.


Autor: Angel Santa Cruz


