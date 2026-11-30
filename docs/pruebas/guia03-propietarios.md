# Pruebas unitarias del módulo Propietarios (Guía 03)

Fecha: 30/11/2026 · Responsable: Angel Santa Cruz

| Caso | Acción | Resultado esperado | RF / RN | Resultado | Observación |
| :--- | :--- | :--- | :--- | :--- | :--- |
| CP01 | Abrir `/propietarios` | 10 propietarios, total 40, «Siguiente »» | RF05 | OK | Paginación en español funcional |
| CP02 | Buscar un DNI existente | Un solo propietario | RF05 | OK | Búsqueda exacta por DNI |
| CP03 | Buscar parte de un apellido en minúsculas | Solo las coincidencias | RF05 | OK | Uso de `ilike` en PostgreSQL |
| CP04 | Con búsqueda activa, ir a la página 2 | La URL conserva `?buscar=` | RF05 | OK | `withQueryString()` activo |
| CP05 | Guardar el formulario vacío | Errores en español en los obligatorios | RF04 | OK | DNI, nombres y apellidos validados |
| CP06 | DNI de 7 dígitos | «exactamente 8 dígitos» y datos conservados | RF04 | OK | Conserva valores con `old()` |
| CP07 | DNI de un propietario existente | «Ya existe un propietario con este DNI.» | RN01 | OK | Regla `unique:propietarios,dni` |
| CP08 | Celular `812345678` | «El celular debe empezar con 9.» | RF04 | OK | Validación `starts_with:9` |
| CP09 | Registrar un propietario válido | Ficha con aviso verde; total 41 | RF04 | OK | Redirección a `propietarios.show` |
| CP10 | Editar solo el celular | Sin error de DNI; aviso verde | RF06 | OK | `Rule::unique()->ignore()` |
| CP11 | Editar con el DNI de otro propietario | «Ya existe un propietario con este DNI.» | RF06, RN01 | OK | Protección contra duplicados |
| CP12 | Eliminar un propietario con mascotas/citas | Aviso rojo; sigue existiendo | RF07 | OK | Verificación previa en `destroy()` |
| CP13 | Eliminar el propietario sin mascotas/citas | Aviso verde; total 40 | RF07 | OK | Eliminación limpia con `DELETE` |
| CP14 | Abrir `/propietarios/99999` | Página 404 | RF05 | OK | Route model binding automático |