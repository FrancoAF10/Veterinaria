CREATE DATABASE VETERINARIA;
USE VETERINARIA;

CREATE TABLE ANIMALES (
    id            INT AUTO_INCREMENT PRIMARY KEY,
    nombre        VARCHAR(40) NOT NULL,
    tipo          VARCHAR(40),
    color         VARCHAR(40),
    genero        ENUM('macho', 'hembra') NOT NULL,
    expediente    VARCHAR(200) NOT NULL
)ENGINE=INNODB;

INSERT INTO ANIMALES( nombre,tipo,color,genero,expediente)VALUES
							('Firulais','Perro','blanco','macho','expediente1.pdf');
							
SELECT * FROM ANIMALES;