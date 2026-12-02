# Arquitectura V1

Arquitectura cliente-servidor, aplicación PHP modular por capas, un único punto de entrada HTTP (`public/index.php`). Sin dependencias externas.

```mermaid
flowchart TD
  U[Usuario] --> V[Vista y JavaScript]
  V -->|HTTP GET /api/health| R[Router]
  R --> C[HealthController]
  C --> D[Database PDO]
  D --> M[(MySQL / MariaDB)]
  C -->|JSON y HTTP| V
```

`app/Core` proporciona configuración, conexión PDO, petición, respuesta y enrutamiento; `app/Controllers` atiende HTTP; `app/Views` contiene HTML sin consultas SQL; `public/assets` separa CSS y JavaScript. `routes` declara las rutas; `config` concentra parámetros; `database` contiene los scripts; `tests` y `docs` respaldan las pruebas y la trazabilidad.

Services, Repositories, Models, Middleware y Validators se incorporarán cuando haya lógica de negocio real, evitando clases vacías. El diagnóstico es una operación técnica simple y no necesita un repositorio de incidencias. Las rutas dinámicas se incorporarán al router cuando se implementen los endpoints de detalle y actualización.

## Modelo lógico de datos

```mermaid
erDiagram
  ROLES ||--o{ USUARIOS : tiene
  USUARIOS ||--o{ INCIDENCIAS : reporta
  USUARIOS o|--o{ INCIDENCIAS : atiende
  TIPOS_INCIDENCIA ||--o{ INCIDENCIAS : clasifica
  INCIDENCIAS ||--o{ HISTORIAL_INCIDENCIAS : registra
  USUARIOS ||--o{ HISTORIAL_INCIDENCIAS : ejecuta
```

El historial referencia también al responsable anterior y nuevo (opcionales). `responsable_id` admite NULL para incidencias sin asignar. Se usan claves foráneas restrictivas para preservar registros, índices para búsquedas por reportante, responsable y estado, y claves únicas para correos y catálogos. Los catálogos se inicializan sin crear cuentas ni incidencias falsas. Los instantes de auditoría se guardarán en UTC mediante la conexión; `fecha_incidencia` representa una fecha local reportada por el usuario.

La atomicidad entre cambios de incidencia y su historial se implementará con transacciones PDO cuando existan las operaciones HU01/HU03/HU04. El esquema no sustituye la autorización ni las reglas de negocio. No hay triggers que registren automáticamente los cambios directos en SQL.
