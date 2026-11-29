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

Autor: Angel Santa Cruz