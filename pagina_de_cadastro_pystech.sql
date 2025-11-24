-- phpMyAdmin SQL Dump
-- versão 5.2.1
-- Host: 127.0.0.1
-- Banco de dados: `banco_pystech`

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";

CREATE DATABASE IF NOT EXISTS banco_pystech;
USE banco_pystech;

-- ============================================
-- Tabela: pagina_cadastro_pystech (tabela antiga)
-- ============================================

CREATE TABLE IF NOT EXISTS pagina_cadastro_pystech (
  nome VARCHAR(100) DEFAULT NULL,
  email VARCHAR(100) NOT NULL,
  senha VARCHAR(100) DEFAULT NULL,
  data DATE NOT NULL,
  hora TIME NOT NULL,
  PRIMARY KEY (email)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- ============================================
-- Tabela: cadastro (paciente)
-- ============================================

CREATE TABLE IF NOT EXISTS cadastro (
  id INT AUTO_INCREMENT PRIMARY KEY,
  nome VARCHAR(100) NOT NULL,
  email VARCHAR(100) NOT NULL,
  senha VARCHAR(100) NOT NULL,
  data DATE NOT NULL,
  hora TIME NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- ============================================
-- Tabela: login (paciente)
-- ============================================

CREATE TABLE IF NOT EXISTS login (
  id INT AUTO_INCREMENT PRIMARY KEY,
  nome VARCHAR(100) NOT NULL,
  senha VARCHAR(100) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- ============================================
-- Tabela: cadastro_medico
-- ============================================

CREATE TABLE IF NOT EXISTS cadastro_medico (
  id INT AUTO_INCREMENT PRIMARY KEY,
  nome VARCHAR(100) NOT NULL,
  email VARCHAR(100) NOT NULL,
  abordagem VARCHAR(100) NOT NULL,
  especialidade VARCHAR(100) NOT NULL,
  registro VARCHAR(30) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- ============================================
-- Tabela: login_medico
-- ============================================

CREATE TABLE IF NOT EXISTS login_medico (
  id INT AUTO_INCREMENT PRIMARY KEY,
  nome VARCHAR(100) NOT NULL,
  senha VARCHAR(100) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

COMMIT;
