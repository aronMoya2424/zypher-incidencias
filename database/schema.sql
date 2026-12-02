-- ZYPHER | V1.0 | MySQL / MariaDB (XAMPP)
-- No elimina tablas ni datos existentes. Importar antes de seed.sql.
CREATE DATABASE IF NOT EXISTS zypher_incidencias
    CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE zypher_incidencias;

CREATE TABLE IF NOT EXISTS roles (
    id TINYINT UNSIGNED NOT NULL AUTO_INCREMENT,
    codigo VARCHAR(30) NOT NULL,
    nombre VARCHAR(60) NOT NULL,
    PRIMARY KEY (id),
    UNIQUE KEY uq_roles_codigo (codigo)
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS usuarios (
    id INT UNSIGNED NOT NULL AUTO_INCREMENT,
    rol_id TINYINT UNSIGNED NOT NULL,
    nombre VARCHAR(120) NOT NULL,
    correo VARCHAR(150) NOT NULL,
    password_hash VARCHAR(255) NOT NULL,
    activo BOOLEAN NOT NULL DEFAULT TRUE,
    creado_en DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY (id),
    UNIQUE KEY uq_usuarios_correo (correo),
    KEY idx_usuarios_rol_activo (rol_id, activo),
    CONSTRAINT fk_usuarios_rol FOREIGN KEY (rol_id) REFERENCES roles (id)
        ON DELETE RESTRICT ON UPDATE RESTRICT
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS tipos_incidencia (
    id SMALLINT UNSIGNED NOT NULL AUTO_INCREMENT,
    nombre VARCHAR(80) NOT NULL,
    activo BOOLEAN NOT NULL DEFAULT TRUE,
    PRIMARY KEY (id),
    UNIQUE KEY uq_tipos_nombre (nombre)
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS incidencias (
    id INT UNSIGNED NOT NULL AUTO_INCREMENT,
    reportante_id INT UNSIGNED NOT NULL,
    responsable_id INT UNSIGNED NULL,
    tipo_id SMALLINT UNSIGNED NOT NULL,
    lugar VARCHAR(150) NOT NULL,
    descripcion TEXT NOT NULL,
    fecha_incidencia DATE NOT NULL,
    estado ENUM('Pendiente','En proceso','Resuelta') NOT NULL DEFAULT 'Pendiente',
    creado_en DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    actualizado_en DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    PRIMARY KEY (id),
    KEY idx_incidencias_reportante (reportante_id, creado_en),
    KEY idx_incidencias_responsable (responsable_id, estado),
    KEY idx_incidencias_estado (estado, creado_en),
    CONSTRAINT fk_incidencias_reportante FOREIGN KEY (reportante_id) REFERENCES usuarios (id) ON DELETE RESTRICT ON UPDATE RESTRICT,
    CONSTRAINT fk_incidencias_responsable FOREIGN KEY (responsable_id) REFERENCES usuarios (id) ON DELETE RESTRICT ON UPDATE RESTRICT,
    CONSTRAINT fk_incidencias_tipo FOREIGN KEY (tipo_id) REFERENCES tipos_incidencia (id) ON DELETE RESTRICT ON UPDATE RESTRICT
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS historial_incidencias (
    id BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
    incidencia_id INT UNSIGNED NOT NULL,
    actor_id INT UNSIGNED NOT NULL,
    accion ENUM('Registro','Asignacion','Cambio de estado') NOT NULL,
    estado_anterior ENUM('Pendiente','En proceso','Resuelta') NULL,
    estado_nuevo ENUM('Pendiente','En proceso','Resuelta') NULL,
    responsable_anterior_id INT UNSIGNED NULL,
    responsable_nuevo_id INT UNSIGNED NULL,
    creado_en DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY (id),
    KEY idx_historial_incidencia (incidencia_id, creado_en, id),
    CONSTRAINT fk_historial_incidencia FOREIGN KEY (incidencia_id) REFERENCES incidencias (id) ON DELETE RESTRICT ON UPDATE RESTRICT,
    CONSTRAINT fk_historial_actor FOREIGN KEY (actor_id) REFERENCES usuarios (id) ON DELETE RESTRICT ON UPDATE RESTRICT,
    CONSTRAINT fk_historial_responsable_anterior FOREIGN KEY (responsable_anterior_id) REFERENCES usuarios (id) ON DELETE RESTRICT ON UPDATE RESTRICT,
    CONSTRAINT fk_historial_responsable_nuevo FOREIGN KEY (responsable_nuevo_id) REFERENCES usuarios (id) ON DELETE RESTRICT ON UPDATE RESTRICT
) ENGINE=InnoDB;
