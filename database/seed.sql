-- Catálogos iniciales propuestos. No crea cuentas ni incidencias ficticias.
USE zypher_incidencias;
INSERT INTO roles (codigo, nombre) VALUES
    ('usuario', 'Usuario institucional'),
    ('tecnico', 'Técnico'),
    ('admin', 'Administrador')
ON DUPLICATE KEY UPDATE codigo = VALUES(codigo);

INSERT INTO tipos_incidencia (nombre) VALUES
    ('Equipo informático'), ('Proyector'), ('Internet y redes'),
    ('Mobiliario'), ('Otro')
ON DUPLICATE KEY UPDATE nombre = VALUES(nombre);
