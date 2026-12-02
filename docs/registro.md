# Registro de avance — V1

| Elemento | Estado | Evidencia |
|---|---|---|
| Alcance del MVP y arquitectura inicial | Preparado | docs/alcance.md; docs/arquitectura.md |
| Núcleo PHP y diagnóstico | Implementado | app/Core; app/Controllers; routes; public |
| Modelo SQL y catálogos | Preparado; pendiente de importar y validar en MySQL/MariaDB | database/schema.sql; database/seed.sql |
| Pruebas locales de código y HTTP | Consultar resultados reales | docs/pruebas-v1.txt |
| Autenticación y cuatro HU | Pendiente | V2–V6 |
| Aporte del integrante 1 en GitHub | Pendiente de revisión y publicación por el equipo | Commit real por registrar |

## Incidencias / limitaciones

- INC-V1-01: El entorno de preparación no dispone de `pdo_mysql` ni de servidor MySQL/MariaDB; no se puede ejecutar la importación ni comprobar la ruta HTTP 200 contra la BD. Prioridad alta para validar V1; pendiente de prueba en XAMPP. El camino de error sí se prueba sin driver.
- INC-V1-02: La redirección inicial desde la raíz del proyecto incluía una ruta de disco. Corregida en `.htaccess` y verificada en Apache (véase `docs/pruebas-v1.txt`). Estado: resuelta en entorno de pruebas.
- La configuración de Apache/XAMPP del equipo no se ha inspeccionado. Confirmar reescritura de rutas y bloqueo de archivos internos localmente antes de avanzar.

## Control de cambios

- CC-01: Se propone añadir `fecha` al contrato de registro (RF01), conservar las cuatro historias MUST y registrar el historial como soporte de HU04. Implementación de contrato pendiente hasta V3–V6.
- CC-02: Se adopta un controlador frontal único y una pantalla técnica de diagnóstico para V1. No es una quinta funcionalidad de negocio.

Responsable, fecha del commit y evidencias reales se completan después de la validación del integrante correspondiente.
