# Plan Bíblico Robert Murray M'Cheyne

Aplicación web en PHP procedimental, MySQL, Tailwind CSS y JavaScript para llevar el seguimiento diario del plan de lectura bíblica de Robert Murray M'Cheyne (365 días).

## Características
- Plan diario de 365 días con 4 lecturas (*Familia* y *Personal*, AT y NT/Salmos).
- Selector sincronizado por **fecha** y **número de día (1–365)**.
- Seguimiento por capítulos con **porcentaje (0–100%)** y **semáforo** por libro en los 66 libros (39 AT + 27 NT).
- Enlaces directos a **YouVersion** (`RVR1960` / `NVI`).
- Reinicio de ciclo conservando el historial en MySQL.