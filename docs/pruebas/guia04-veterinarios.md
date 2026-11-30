# Pruebas del módulo Veterinarios (Guía 04)

Fecha: 30/11/2026 · Responsable: Angel Santa Cruz

| Caso | Acción | Resultado esperado | RF / RN | Resultado | Observación |
| :--- | :--- | :--- | :--- | :--- | :--- |
| CP01 | Abrir `/veterinarios` | 5 activos con etiqueta verde y n.° de citas | RF08 | OK | Filtro por defecto en «Activos» |
| CP02 | Filtro Inactivos / Todos | 1 / 6 veterinarios | RF09 | OK | Etiqueta roja en inactivos |
| CP03 | Especialidad + texto en búsqueda | Solo resultados de esa especialidad | RF08 | OK | Agrupación con paréntesis `where(fn)` |
| CP04 | Guardar formulario vacío | Errores en español; cuenta y celular opcionales | RF08 | OK | `StoreVeterinarioRequest` activo |
| CP05 | Colegiatura inválida (`123`) | «La colegiatura debe tener el formato CMVP-#####» | RF08 | OK | Validación `regex:/^CMVP-\d{4,6}$/` |
| CP06 | DNI o colegiatura existentes | Mensaje de duplicado en español | RN01 | OK | Reglas `unique` en `veterinarios` |
| CP07 | Con F12, cambiar especialidad a «Cardiología» | «Seleccione una especialidad de la lista.» | RF08 | OK | `Rule::in(Veterinario::ESPECIALIDADES)` |
| CP08 | Registrar con cuenta `vet2@huellas.test` | Aviso verde; total activos incrementa | RF08 | OK | Cuenta vinculada 1:1 |
| CP09 | Abrir selector de cuentas al registrar otro | `vet2@huellas.test` ya no aparece | RF08 | OK | Filtro `whereDoesntHave('veterinario')` |
| CP10 | Editar solo la especialidad | Sin falsos duplicados en DNI/colegiatura/cuenta | RF08 | OK | `Rule::unique()->ignore($id)` |
| CP11 | Editar con la colegiatura de otro | «Esta colegiatura ya está registrada.» | RN01 | OK | Protección contra duplicados |
| CP12 | Desactivar a la Dra. Huamán | Aviso con 14 citas por reprogramar; Inactivo | RF09 | OK | Baja lógica sin pérdida de historial |
| CP13 | Activarla de nuevo | Aviso verde y etiqueta Activo | RF09 | OK | Alternancia booleana en `cambiarEstado()` |
| CP14 | `route:list --path=veterinarios` | 7 rutas, sin ruta `DELETE` | RF09 | OK | `->except(['destroy'])` verificado |