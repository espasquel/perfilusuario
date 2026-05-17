CREATE DATABASE IF NOT EXISTS perfilusuario
    CHARACTER SET utf8mb4
    COLLATE utf8mb4_unicode_ci;

USE perfilusuario;

CREATE TABLE IF NOT EXISTS usuarios (
    id             INT          NOT NULL AUTO_INCREMENT,
    cedula         VARCHAR(20)  NOT NULL,
    nombre         VARCHAR(100) NOT NULL,
    correo         VARCHAR(150) NOT NULL,
    password       VARCHAR(255) NOT NULL,
    fecha_registro DATETIME     NOT NULL DEFAULT CURRENT_TIMESTAMP,

    PRIMARY KEY (id),
    UNIQUE KEY uq_cedula (cedula),
    UNIQUE KEY uq_correo (correo)
)
ENGINE = InnoDB
DEFAULT CHARSET = utf8mb4
COLLATE = utf8mb4_unicode_ci;
