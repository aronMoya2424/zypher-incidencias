# Delimitación del MVP

Fuente: Actividad 4 (MoSCoW y Product Backlog), Actividad 9 (API REST), validación del prototipo y sesión 11 (págs. 10, 28–31).

| Historia MUST | Criterio principal | Incremento |
|---|---|---|
| HU01 Registrar | Descripción, tipo, fecha y lugar; persistencia e ID único; Pendiente | V3 |
| HU02 Consultar | Listado y detalle; estado y responsable | V4 |
| HU03 Asignar | Administrador selecciona responsable activo y lo asocia | V5 |
| HU04 Actualizar | Técnico asignado o admin; nuevo estado e historial persistentes | V6 |

V1 prepara arquitectura y datos. V2 implementará autenticación y autorización (RNF03/RNF10); V7 consolida integración, calidad, usabilidad y pruebas. No se cuentan como funcionalidades adicionales. El historial de cambios se registrará con HU04 y se visualizará de manera básica en el detalle; HU05 como módulo independiente, HU06, HU07, HU08 y funciones avanzadas quedan para después.

## Decisiones de diseño acordadas

- Tres roles: usuario, técnico, administrador. El usuario consulta sus propias incidencias; técnico consulta las propias y las asignadas; admin consulta todas. El servidor aplicará permisos en V2 y en cada operación posterior.
- Estados: Pendiente, En proceso, Resuelta. Cierre formal fuera del MVP. Transiciones propuestas: Pendiente → En proceso → Resuelta; se exige asignación para comenzar atención. Aún no implementadas.
- Fecha de incidencia es obligatoria (RF01); se distinguirá del instante de creación. Los estados y roles no se confiarán al frontend.
- Mantener el diseño institucional azul/verde del prototipo y notificaciones breves; validar continuidad al recargar. La pantalla técnica de V1 es una referencia de estilo, no una reproducción del Figma.
- No inventar resultados de encuestas, pruebas de usuarios ni commits. Registrar únicamente evidencia real.
