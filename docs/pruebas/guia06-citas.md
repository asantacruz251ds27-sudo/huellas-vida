# Pruebas del módulo Citas (Guía 06)

Fecha: 10/12/2026 · Responsable: Angel Santa Cruz

| Caso | Resultado | Observación |
|------|-----------|-------------|
| CP01 | OK | Listado paginado y filtro de citas de hoy funcionando |
| CP02 | OK | Filtros combinados por estado y veterinario |
| CP03 | OK | Búsqueda por mascota, apellido o DNI del propietario |
| CP04 | OK | Veterinario visualiza únicamente sus citas |
| CP05 | OK | Validación en español en campos obligatorios |
| CP06 | OK | Rechazo de fechas pasadas (RN03) |
| CP07 | OK | Rechazo de horas fuera de turnos de 30 min (RN02) |
| CP08 | OK | Rechazo de veterinario inactivo (RN04) |
| CP09 | OK | Registro correcto con estado pendiente y duración 30 min |
| CP10 | OK | Rechazo de cruce de horario para el mismo veterinario (RF11) |
| CP11 | OK | Rechazo de cruce de horario para la misma mascota (RF11) |
| CP12 | OK | Turnos contiguos aceptados sin falso cruce (RN02) |
| CP13 | OK | Cancelación libera el turno para reprogramación |
| CP14 | OK | Transición pendiente -> confirmada (RF12) |
| CP15 | OK | Transición confirmada -> cancelada sin botones posteriores (RF12) |
| CP16 | OK | Bloqueo de edición en citas canceladas/atendidas (RN06) |
| CP17 | OK | Edición sin cambios de horario no genera falso cruce |
| CP18 | OK | Veterinario confirma citas propias sin acceso a edición |
| CP19 | OK | Policy deniega (403) acceso a citas de otro veterinario |
| CP20 | OK | Middleware bloquea (403) acceso de veterinario a crear citas |
| CP21 | OK | Agenda diaria del veterinario ignora parámetro ?veterinario |
| CP22 | OK | Recepción/Admin navega entre veterinarios y fechas en agenda |
| CP23 | OK | Enlace Programar precarga veterinario, fecha y hora |
| CP24 | OK | Edición exige reasignar si el veterinario fue desactivado (RN04) |