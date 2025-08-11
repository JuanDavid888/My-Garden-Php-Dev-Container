-- Active: 1754912416052@@127.0.0.1@3306@garden_php

-- Database configuration

SHOW DATABASES;

CREATE DATABASE IF NOT EXISTS garden_php

USE garden_php;

SHOW TABLES;

-- Tables configuration

CREATE TABLE plantas (
    id INT NOT NULL AUTO_INCREMENT PRIMARY KEY,
    nombre VARCHAR(100) NOT NULL UNIQUE,
    familia VARCHAR(150) NOT NULL,
    categoria VARCHAR(150) NOT NULL
);

CREATE TABLE riego (
    id INT NOT NULL AUTO_INCREMENT PRIMARY KEY,
    categoria VARCHAR(150) NOT NULL UNIQUE,
    frecuencia_riego VARCHAR(50) NOT NULL
);

CREATE TABLE usuarios (
    id INT NOT NULL AUTO_INCREMENT PRIMARY KEY,
    nombre VARCHAR(100) NOT NULL UNIQUE,
    correo VARCHAR(100) NOT NULL UNIQUE,
    contrasena VARCHAR(255) NOT NULL,
);

INSERT INTO plantas(nombre, familia, categoria) VALUES
('Aloe Vera', 'Asphodelaceae', 'cactus'),
('Lavanda', 'Lamiaceae', 'ornamental');

INSERT INTO hitorial_riego(categoria, frecuencia_riego) VALUES
('cactus', '10 dias'),
('ornamental', '3 dias'),
('frutal', '5 dias');

INSERT INTO usuarios(nombre, correo, contrasena) VALUES
('adrian', 'adrian@gmail.com', SHA2('h3ll0.', 512)),
('ana', 'ana@gmail.com', SHA2('h3ll0.', 512));