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


Autor: Angel Santa Cruz


