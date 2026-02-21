CREATE DATABASE IF NOT EXISTS login;
USE login;

/*TABLA: roles*/
/*Guardamos los tipos de usuario (Administrador, Editor, etc.)*/
CREATE TABLE roles (
    id_rol     INT AUTO_INCREMENT PRIMARY KEY,
    nombre_rol VARCHAR(50) NOT NULL
);

/*TABLA: personas*/
/*Guardamos los datos personales de cada usuario*/
CREATE TABLE personas (
    id_persona INT AUTO_INCREMENT PRIMARY KEY,
    nombre     VARCHAR(100) NOT NULL,
    correo     VARCHAR(100) NOT NULL
);

/*TABLA: usuarios*/
/*Guardamos el usuario y contraseña para el login*/
/*Se relaciona con personas y roles mediante llaves foráneas*/
CREATE TABLE usuarios (
    id_usuario INT AUTO_INCREMENT PRIMARY KEY,
    usuario    VARCHAR(50)  NOT NULL,
    password   VARCHAR(50)  NOT NULL,
    id_persona INT NOT NULL,
    id_rol     INT NOT NULL,
    FOREIGN KEY (id_persona) REFERENCES personas(id_persona),
    FOREIGN KEY (id_rol)     REFERENCES roles(id_rol)
);

/*DATOS DE PRUEBA - ROLES (mínimo 3 registros)*/
INSERT INTO roles (nombre_rol) VALUES
('Administrador'),
('Editor'),
('Visitante');

/*DATOS DE PRUEBA - PERSONAS (mínimo 3 registros)*/
INSERT INTO personas (nombre, correo) VALUES
('Carlos Ramírez', 'carlos@pokewiki.com'),
('Laura Torres',   'laura@pokewiki.com'),
('Miguel López',   'miguel@pokewiki.com');


/*DATOS DE PRUEBA - USUARIOS (mínimo 3 registros)*/
/*Usuario de prueba principal: admin / 12345*/
INSERT INTO usuarios (usuario, password, id_persona, id_rol) VALUES
('admin',  '12345',    1, 1),
('laura',  'abcde',    2, 2),
('miguel', 'qwerty',   3, 3);
