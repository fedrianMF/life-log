# Arquitectura

> Documento para personas: resume el porqué de la arquitectura. Las reglas que siguen los agentes están en `.agents/docs/architecture.md` y `.agents/docs/code-conventions.md`; si algo cambia, se cambia allí.

- Monolito Laravel modular.
- Rutas Laravel y páginas Vue mediante Inertia.
- Sin API interna mientras no exista otro consumidor.
- Línea de tiempo común con detalles tipados por módulo.
- Métricas importantes en columnas; JSON solo para experimentos.

No crear abstracciones antes de tener un caso real.
