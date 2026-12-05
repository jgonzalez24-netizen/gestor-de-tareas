CREATE DATABASE IF NOT EXISTS edutask
  CHARACTER SET utf8mb4
  COLLATE utf8mb4_unicode_ci;
USE edutask;

CREATE TABLE usuario (
    id_usuario INT AUTO_INCREMENT PRIMARY KEY,
    nombres VARCHAR(100) NOT NULL,
    apellidos VARCHAR(100) NOT NULL,
    email VARCHAR(255) NOT NULL UNIQUE,
    contrasena VARCHAR(255) NOT NULL,
    activo BOOLEAN DEFAULT TRUE,
    fecha_registro DATETIME DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE preferencia_usuario (
    id_preferencia INT AUTO_INCREMENT PRIMARY KEY,
    id_usuario INT NOT NULL UNIQUE,
    recordatorio_default_min INT DEFAULT 15,
    notificaciones_activas BOOLEAN DEFAULT TRUE,
    dias_estudio VARCHAR(50) DEFAULT 'Lun,Mar,Mié,Jue,Vie',
    hora_inicio_estudio TIME DEFAULT '18:00:00',
    hora_fin_estudio TIME DEFAULT '20:00:00',
    recordar_entregas BOOLEAN DEFAULT TRUE,
    recordar_estudio BOOLEAN DEFAULT TRUE,
    notif_correo BOOLEAN DEFAULT FALSE,
    resumen_diario BOOLEAN DEFAULT TRUE,
    inicio_semana VARCHAR(20) DEFAULT 'Lunes',
    vista_calendario VARCHAR(20) DEFAULT 'Mensual',
    formato_hora VARCHAR(10) DEFAULT '24h',
    FOREIGN KEY (id_usuario)
        REFERENCES usuario(id_usuario)
        ON DELETE CASCADE
);

CREATE TABLE materia (
    id_materia INT AUTO_INCREMENT PRIMARY KEY,
    id_usuario INT NOT NULL,
    nombre VARCHAR(150) NOT NULL,
    profesor VARCHAR(150),
    color VARCHAR(30),
    descripcion TEXT,
    FOREIGN KEY (id_usuario)
        REFERENCES usuario(id_usuario)
        ON DELETE CASCADE
);

CREATE TABLE horario_clase (
    id_horario INT AUTO_INCREMENT PRIMARY KEY,
    id_materia INT NOT NULL,
    dia_semana ENUM(
        'lunes', 'martes', 'miercoles', 'jueves',
        'viernes', 'sabado', 'domingo'
    ) NOT NULL,
    hora_inicio TIME NOT NULL,
    hora_fin TIME NOT NULL,
    aula VARCHAR(100),
    FOREIGN KEY (id_materia)
        REFERENCES materia(id_materia)
        ON DELETE CASCADE
);

CREATE TABLE tarea (
    id_tarea INT AUTO_INCREMENT PRIMARY KEY,
    id_usuario INT NOT NULL,
    id_materia INT NULL,
    nombre VARCHAR(150) NOT NULL,
    descripcion TEXT,
    fecha_entrega DATE NOT NULL,
    hora_entrega TIME,
    prioridad ENUM('baja', 'media', 'alta', 'urgente') DEFAULT 'media',
    estado ENUM('pendiente', 'en_progreso', 'completada', 'cancelada')
        DEFAULT 'pendiente',
    es_importante BOOLEAN DEFAULT FALSE,
    fecha_creacion DATETIME DEFAULT CURRENT_TIMESTAMP,
    fecha_completada DATETIME NULL,
    INDEX idx_tarea_fecha_entrega (fecha_entrega),
    INDEX idx_tarea_estado (estado),
    FOREIGN KEY (id_usuario)
        REFERENCES usuario(id_usuario)
        ON DELETE CASCADE,
    FOREIGN KEY (id_materia)
        REFERENCES materia(id_materia)
        ON DELETE CASCADE
);

CREATE TABLE recordatorio (
    id_recordatorio INT AUTO_INCREMENT PRIMARY KEY,
    id_tarea INT NOT NULL,
    anticipacion_minutos INT DEFAULT 15,
    activo BOOLEAN DEFAULT TRUE,
    FOREIGN KEY (id_tarea)
        REFERENCES tarea(id_tarea)
        ON DELETE CASCADE
);

CREATE TABLE recuperacion_contrasena (
    id_recuperacion INT AUTO_INCREMENT PRIMARY KEY,
    id_usuario INT NOT NULL,
    token VARCHAR(255) NOT NULL UNIQUE,
    fecha_expiracion DATETIME NOT NULL,
    usado BOOLEAN NOT NULL DEFAULT FALSE,
    fecha_creacion DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (id_usuario)
        REFERENCES usuario(id_usuario)
        ON DELETE CASCADE
);

-- Usuario de prueba (contraseña: 12345)
INSERT INTO usuario (nombres, apellidos, email, contrasena, activo)
VALUES ('Jesus Alberto', 'Gonzalez Acevedo', 'jesus@gmail.com', '$2y$10$UgRA/UgmFp0tG0JqGEaPzOSEj7sntp1NGv9NRcPa8AYS2K56vWhwq', TRUE);
