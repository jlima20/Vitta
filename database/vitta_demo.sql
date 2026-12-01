-- Banco de demonstração do projeto Vitta
-- Contém estrutura e dicas genéricas; não inclui cadastros ou dados pessoais.

CREATE DATABASE IF NOT EXISTS `vitta_demo`
  DEFAULT CHARACTER SET utf8mb4
  COLLATE utf8mb4_general_ci;
USE `vitta_demo`;

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
SET time_zone = "+00:00";

CREATE TABLE IF NOT EXISTS `cadastro` (
  `id_cadastro` int(11) NOT NULL AUTO_INCREMENT,
  `nome_completo` varchar(100) NOT NULL,
  `usuario` varchar(50) NOT NULL,
  `data_nascimento` date NOT NULL,
  `email` varchar(100) NOT NULL,
  `cpf` varchar(14) DEFAULT NULL,
  `celular` varchar(20) NOT NULL,
  `cep` varchar(10) NOT NULL,
  `numero_casa` varchar(10) NOT NULL,
  `endereco` varchar(150) DEFAULT NULL,
  `bairro` varchar(30) DEFAULT NULL,
  `senha` varchar(200) NOT NULL,
  PRIMARY KEY (`id_cadastro`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

CREATE TABLE IF NOT EXISTS `dicas_saude` (
  `id_dica` int(11) NOT NULL AUTO_INCREMENT,
  `texto` varchar(255) NOT NULL,
  `categoria` enum('alimentacao','exercicio','mental','geral') NOT NULL,
  PRIMARY KEY (`id_dica`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

CREATE TABLE IF NOT EXISTS `objetivos` (
  `id_objetivos` int(11) NOT NULL AUTO_INCREMENT,
  `id_cadastro` int(11) NOT NULL,
  `idade` int(11) DEFAULT NULL,
  `genero` varchar(15) DEFAULT NULL,
  `peso` int(11) DEFAULT NULL,
  `altura` int(11) DEFAULT NULL,
  `atividade` varchar(15) DEFAULT NULL,
  `objetivo` varchar(45) DEFAULT NULL,
  `descricao` varchar(200) DEFAULT NULL,
  `saude` varchar(150) DEFAULT NULL,
  PRIMARY KEY (`id_objetivos`),
  KEY `fk_id_cadastro` (`id_cadastro`),
  CONSTRAINT `fk_id_cadastro` FOREIGN KEY (`id_cadastro`)
    REFERENCES `cadastro` (`id_cadastro`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- Conteúdo demonstrativo para a página inicial.
INSERT INTO `dicas_saude` (`texto`, `categoria`) VALUES
('Inclua frutas, verduras e legumes variados nas refeições do dia a dia.', 'alimentacao'),
('Procure manter uma rotina de movimento adequada à sua condição e orientação profissional.', 'exercicio'),
('Reserve momentos de pausa e descanso ao longo da rotina.', 'mental'),
('Manter uma rotina de sono regular pode contribuir para o bem-estar.', 'geral'),
('Beba água ao longo do dia e ajuste a quantidade às suas necessidades.', 'alimentacao');
