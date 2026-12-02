# ZYPHER — Sistema Web de Gestión de Incidencias Institucionales

**Versión 1.0.0 · Incremento 1: arquitectura y persistencia**

Aplicaciones con Enfoque Tecnológico | IESP Simón Bolívar | Sesión 11

Esta entrega establece una base técnica ejecutable. El diagnóstico verifica una API real y la conexión a la base de datos. No es todavía el MVP completo: no incluye autenticación ni operaciones de negocio.

## Requisitos

- XAMPP con Apache, MySQL o MariaDB y PHP 8.1 o superior, extensión `pdo_mysql`, módulo `mod_rewrite` habilitado y `AllowOverride All` para la carpeta del proyecto.
- Navegador moderno. Git para registrar los aportes reales del equipo.

## Instalación local en Windows

1. Extraer el ZIP. Copiar la carpeta `zypher-incidencias` a `C:\xampp\htdocs\`.
2. Iniciar Apache y MySQL en XAMPP. Si el puerto de MySQL no es 3306, usar el puerto real en el paso siguiente.
3. Copiar `.env.example` como `.env` (comprobar que Windows no añada `.txt`). Ajustar host, puerto, nombre, usuario y contraseña. El nombre predeterminado es `zypher_incidencias`; si se modifica, adaptar ambos scripts SQL. `root` sin contraseña es solo un valor de ejemplo para un entorno local aislado; no usarlo en producción.
4. Entrar a `http://localhost/phpmyadmin/` e importar `database/schema.sql` desde la pantalla principal. Después seleccionar la BD `zypher_incidencias` e importar `database/seed.sql`. Los scripts no eliminan registros ni tablas.
5. Abrir `http://localhost/zypher-incidencias/public/`. Si Apache usa un puerto diferente (p. ej. 8080), añadirlo a localhost. Pulsar **Comprobar conexión**.
6. Abrir `http://localhost/zypher-incidencias/public/api/health`. Debe devolver HTTP 200 con estado `operativo` si la BD y las tablas están accesibles. Un 503 indica que no se pudieron verificar. Consultar `storage/logs/php-error.log` localmente y revisar la configuración.
7. Verificar también los catálogos con las pruebas de BD (ver abajo). Confirmar que `http://localhost/zypher-incidencias/config/database.php` devuelve 403 y no expone archivos internos. Si no ocurre, no usar esa configuración de Apache; configurar un VirtualHost cuyo DocumentRoot sea `public/`.

### Alternativa recomendada para un servidor real

Configurar el DocumentRoot directamente en `public/`, habilitar HTTPS, mantener la configuración fuera de la raíz pública, utilizar una cuenta de BD dedicada con permisos mínimos y restringir el diagnóstico técnico. No publicar esta versión en Internet: aún no tiene autenticación de negocio. La protección `.htaccess` de la raíz es para el entorno local Apache con las directivas habilitadas.

### Pruebas desde CMD

```bat
cd C:\xampp\htdocs\zypher-incidencias
C:\xampp\php\php.exe tests\unit.php
C:\xampp\php\php.exe tests\database.php
```

En Postman: GET `/api/health` (200 con BD operativa, 503 si no puede verificarse), POST a la misma ruta (405), GET `/api/no-existe` (404). Las rutas deben incluir `/zypher-incidencias/public` si se usa htdocs.

Para desarrollo con servidor PHP integrado (sin Apache), ejecutar desde la raíz del proyecto: `php -S 127.0.0.1:8080 -t public tests/dev-router.php`. Abrir `http://127.0.0.1:8080/`.

## Registro real de la versión

Solo después de instalar y verificar, desde el repositorio del equipo:

```sh
git status
git add .
git diff --cached --stat
git commit -m "Implementa arquitectura base y persistencia"
git push
```

Si el repositorio ya tiene contenido, no reemplazarlo sin revisar: primero `git pull` y trabajar en la rama acordada. Si es un repositorio nuevo, inicializar y conectar el remoto real antes de publicar. No subir `.env` ni logs. No se han creado commits ni publicado nada en GitHub desde esta entrega.

## Documentación de V1

- `docs/alcance.md`: trazabilidad de requerimientos y siete incrementos.
- `docs/arquitectura.md`: estructura y modelo de datos.
- `docs/api.md`: diagnóstico actual y contrato futuro propuesto.
- `docs/registro.md`: avance y limitaciones verificables.
- `docs/pruebas-v1.txt`: resultados de pruebas ejecutadas durante la preparación.
