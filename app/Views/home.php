<!doctype html>
<html lang="es">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>ZYPHER | Diagnóstico del MVP</title>
    <link rel="stylesheet" href="assets/css/app.css">
    <script src="assets/js/health.js" defer></script>
</head>
<body>
    <header class="topbar">
        <a class="brand" href="./"><span class="brand-mark" aria-hidden="true">Z</span><span>ZYPHER <small>Incidencias institucionales</small></span></a>
        <span class="version">V1.0 · Base técnica</span>
    </header>
    <main class="container">
        <section class="intro">
            <p class="eyebrow">APLICACIONES CON ENFOQUE TECNOLÓGICO</p>
            <h1>Diagnóstico del sistema</h1>
            <p>Verifica la integración inicial entre la interfaz, la API y la persistencia. Esta versión prepara el entorno para las funcionalidades del MVP.</p>
        </section>
        <section class="panel" aria-labelledby="diagnostico-titulo">
            <div class="panel-heading"><div><h2 id="diagnostico-titulo">Estado de los componentes</h2><p>Resultado obtenido del servidor, no simulado.</p></div><button id="retry" type="button">Comprobar conexión</button></div>
            <div class="status-grid">
                <article class="status-item"><h3>Frontend</h3><p class="status ok">Página cargada</p></article>
                <article class="status-item"><h3>API REST</h3><p id="api-status" class="status">Sin comprobar</p></article>
                <article class="status-item"><h3>Base de datos y tablas</h3><p id="db-status" class="status">Sin comprobar</p></article>
            </div>
            <p id="message" class="message" role="status" aria-live="polite">Iniciando diagnóstico…</p>
            <p class="endpoint">Endpoint técnico: <code>GET /api/health</code></p>
        </section>
        <section class="panel" aria-labelledby="alcance-titulo">
            <h2 id="alcance-titulo">Alcance del MVP</h2>
            <p>Las funcionalidades siguientes se implementarán en incrementos posteriores.</p>
            <ol class="roadmap">
                <li><span>HU01</span> Registrar incidencia</li>
                <li><span>HU02</span> Consultar incidencia</li>
                <li><span>HU03</span> Asignar responsable</li>
                <li><span>HU04</span> Actualizar estado</li>
            </ol>
        </section>
    </main>
    <footer>IESP Simón Bolívar · Proyecto académico ZYPHER</footer>
</body>
</html>
