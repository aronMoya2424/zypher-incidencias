# Contrato de API — V1

## Implementado

`GET /api/health` (diagnóstico técnico, no historia de usuario): verifica acceso PDO y existencia de cinco tablas. No comprueba los catálogos, las restricciones ni las funcionalidades de negocio; para los catálogos utilizar `tests/database.php`.

HTTP 200, ejemplo de respuesta esperada si la BD está operativa:

```json
{"estado":"operativo","api":"disponible","base_datos":"conectada","esquema":"tablas_disponibles","version":"1.0.0","mensaje":"Conexión y tablas principales verificadas."}
```

HTTP 503 si falla la verificación, sin datos de conexión en la respuesta. HTTP 404 para rutas no registradas, 405 para métodos incorrectos y 500 ante errores no previstos.

## Propuesto para incrementos posteriores (no implementado)

| Método | Ruta | Historia / propósito |
|---|---|---|
| POST | /api/incidencias | HU01 |
| GET | /api/incidencias | HU02 listado autorizado y búsqueda |
| GET | /api/incidencias/{id} | HU02 detalle e historial básico |
| PATCH | /api/incidencias/{id}/responsable | HU03 |
| PATCH | /api/incidencias/{id}/estado | HU04 |
| POST | /api/auth/login | Autenticación |
| POST | /api/auth/logout | Cierre de sesión |
| GET | /api/auth/me | Sesión actual |
| GET | /api/responsables | Catálogo de técnicos autorizados |
| GET | /api/tipos-incidencia | Catálogo de tipos activos |

Se conserva el contrato de Actividad 9, añadiendo `fecha` (YYYY-MM-DD) a la solicitud de HU01, para cumplir RF01 y sus criterios de aceptación. El backend resolverá `tipo` a `tipo_id` del catálogo; el reportante se obtiene de la sesión.

```json
{"lugar":"Laboratorio 2","descripcion":"Computadora no enciende","tipo":"Equipo informático","fecha":"2026-11-30"}
```

Respuesta prevista 201: `{"id":15,"mensaje":"Incidencia registrada","estado":"Pendiente"}`.

HU03 conserva `responsable_id`; HU04 conserva `estado`. Se prevén 400 para entrada inválida, 401 para sesión ausente, 403 para permisos insuficientes, 404 para registro no visible o inexistente según la política de acceso, y 500 para errores inesperados. La política de autorización y el token CSRF para solicitudes modificadoras se detallarán en V2. Los ejemplos son propuestas, no resultados de pruebas.
