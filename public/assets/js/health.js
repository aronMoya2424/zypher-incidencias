'use strict';

const retry = document.querySelector('#retry');
const apiStatus = document.querySelector('#api-status');
const dbStatus = document.querySelector('#db-status');
const message = document.querySelector('#message');

function setStatus(element, label, state = '') {
    element.textContent = label;
    element.className = `status ${state}`.trim();
}

async function checkHealth() {
    retry.disabled = true;
    setStatus(apiStatus, 'Comprobando…');
    setStatus(dbStatus, 'Comprobando…');
    message.textContent = 'Consultando la API…';
    try {
        const response = await fetch('api/health', { headers: { Accept: 'application/json' }, cache: 'no-store' });
        const data = await response.json();
        if (data.api !== 'disponible') {
            throw new Error('Respuesta inesperada');
        }
        setStatus(apiStatus, 'Disponible', 'ok');
        if (response.ok && data.esquema === 'tablas_disponibles') {
            setStatus(dbStatus, 'Conectada · tablas verificadas', 'ok');
        } else {
            setStatus(dbStatus, 'No verificada', 'error');
        }
        message.textContent = `HTTP ${response.status} · ${data.mensaje}`;
    } catch {
        setStatus(apiStatus, 'No disponible', 'error');
        setStatus(dbStatus, 'Sin comprobar');
        message.textContent = 'No se pudo consultar la API. Verifica Apache y las rutas del proyecto.';
    } finally {
        retry.disabled = false;
    }
}
retry.addEventListener('click', checkHealth);
checkHealth();
