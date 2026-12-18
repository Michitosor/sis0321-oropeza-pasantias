# Visión y alcance · P-09 Pasantías

## Problema u oportunidad
El supervisor de pasantías lleva las horas de cada practicante en planillas separadas.
No hay una forma rápida de saber quién se queda corto antes de fin de mes, y recién
se descubre cuando el practicante ya está inhabilitado. El sistema centraliza los
registros diarios y muestra, en un solo panel, a quién le faltan horas y cuántas.

## Usuarios y roles
- **Supervisor de pasantías:** registra practicantes, carga y descuenta horas, fija la meta, ve el panel.
- **Coordinador académico:** revisa el resumen general y autoriza excepciones de horas.

## Alcance incluido
- Alta de practicantes con nombre único y meta opcional.
- Registro de horas (carga y descuento) con reglas RN-01 a RN-05.
- Saldo derivado por vista SQL, sin columna de saldo.
- Alertas con brecha, panel ordenado por brecha y resumen.
- Bitácora de acciones (crear, editar, anular) con borrado lógico.

## Alcance excluido
- Evaluación de desempeño o calificaciones del practicante.
- Integración con sistemas de la universidad.
- Login con gestión de cuentas (se resuelve con roles básicos para el alcance).
- Reportes históricos y exportación a PDF.

## Caso funcional principal
El supervisor registra 6 horas a un practicante para una fecha pasada. El sistema valida
que la fecha no sea futura y que el día no supere 8 h. Si es válido, guarda el evento y
recalcula el saldo desde la vista. Si el saldo queda por debajo de la meta, el practicante
aparece en el panel con su brecha, ordenado de mayor a menor déficit.