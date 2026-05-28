-- Script de création de la base de données CREM Solution
-- Gestion des Stagiaires

-- Créer la base de données
CREATE DATABASE IF NOT EXISTS `crem_stagiaires` DEFAULT CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE `crem_stagiaires`;

-- ============================================
-- Table: utilisateurs
-- ============================================
CREATE TABLE IF NOT EXISTS `utilisateurs` (
  `id` INT PRIMARY KEY AUTO_INCREMENT,
  `username` VARCHAR(50) UNIQUE NOT NULL,
  `password` VARCHAR(255) NOT NULL,
  `email` VARCHAR(100) NOT NULL,
  `nom` VARCHAR(100) NOT NULL,
  `prenom` VARCHAR(100) NOT NULL,
  `role` ENUM('admin', 'user') DEFAULT 'user',
  `date_creation` TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ============================================
-- Table: stagiaires
-- ============================================
CREATE TABLE IF NOT EXISTS `stagiaires` (
  `id` INT PRIMARY KEY AUTO_INCREMENT,
  `nom` VARCHAR(100) NOT NULL,
  `prenom` VARCHAR(100) NOT NULL,
  `email` VARCHAR(100) NOT NULL,
  `telephone` VARCHAR(20),
  `date_naissance` DATE,
  `adresse` VARCHAR(255),
  `ville` VARCHAR(100),
  `code_postal` VARCHAR(10),
  `pays` VARCHAR(100),
  `diplome` VARCHAR(100),
  `universite` VARCHAR(100),
  `domaine_etude` VARCHAR(100),
  `date_debut` DATE NOT NULL,
  `date_fin` DATE NOT NULL,
  `duree_semaines` INT,
  `departement` VARCHAR(100),
  `encadrant` VARCHAR(100),
  `description_poste` TEXT,
  `statut` ENUM('En cours', 'Terminé', 'Annulé') DEFAULT 'En cours',
  `date_creation` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  `date_modification` TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  KEY `idx_statut` (`statut`),
  KEY `idx_date_debut` (`date_debut`),
  KEY `idx_universite` (`universite`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ============================================
-- Table: evaluations
-- ============================================
CREATE TABLE IF NOT EXISTS `evaluations` (
  `id` INT PRIMARY KEY AUTO_INCREMENT,
  `stagiaire_id` INT NOT NULL,
  `date_evaluation` DATE,
  `note_competences` INT,
  `note_adaptation` INT,
  `note_autonomie` INT,
  `commentaires` TEXT,
  `evaluateur` VARCHAR(100),
  `date_creation` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (`stagiaire_id`) REFERENCES `stagiaires`(`id`) ON DELETE CASCADE,
  KEY `idx_stagiaire` (`stagiaire_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ============================================
-- Insérer l'utilisateur admin par défaut
-- ============================================
-- Mot de passe : admin123 (hashé avec password_hash en PHP)
INSERT INTO `utilisateurs` 
(`username`, `password`, `email`, `nom`, `prenom`, `role`) 
VALUES 
('admin', '$2y$10$V7T2FQqFrFqZ7sZnTkWBuuQFuVQvZhT8K1KqhH5LYhD9bE5F0RvPa', 'admin@cremsolution.com', 'Admin', 'CREM', 'admin');

-- ============================================
-- Insérer des données d'exemple
-- ============================================
INSERT INTO `stagiaires` 
(`nom`, `prenom`, `email`, `telephone`, `date_naissance`, `adresse`, `ville`, `code_postal`, `pays`, `diplome`, `universite`, `domaine_etude`, `date_debut`, `date_fin`, `departement`, `encadrant`, `description_poste`, `statut`) 
VALUES 
('Dupont', 'Jean', 'jean.dupont@email.com', '06 12 34 56 78', '2002-03-15', '123 Rue de Paris', 'Paris', '75001', 'France', 'Master', 'Sorbonne Université', 'Informatique', '2026-01-15', '2026-06-15', 'IT', 'Marie Bernard', 'Stage en développement web full-stack', 'En cours'),
('Martin', 'Sophie', 'sophie.martin@email.com', '06 87 65 43 21', '2003-07-22', '456 Rue de Lyon', 'Lyon', '69001', 'France', 'Licence', 'Université Claude Bernard', 'Réseaux et Télécommunications', '2026-02-01', '2026-07-01', 'Infrastructure', 'Pierre Lemaire', 'Stage d\'infrastructure et administration réseau', 'En cours'),
('Bernard', 'Marc', 'marc.bernard@email.com', '06 11 22 33 44', '2001-11-05', '789 Rue de Marseille', 'Marseille', '13001', 'France', 'Master', 'Aix-Marseille Université', 'Cybersécurité', '2025-09-01', '2025-12-15', 'Sécurité', 'Luc Fortier', 'Stage en cybersécurité et audit sécurité', 'Terminé');

-- ============================================
-- Ajouter des index pour les performances
-- ============================================
ALTER TABLE `stagiaires` ADD INDEX `idx_email` (`email`);
ALTER TABLE `stagiaires` ADD INDEX `idx_date_modification` (`date_modification`);
ALTER TABLE `utilisateurs` ADD INDEX `idx_username` (`username`);

-- ============================================
-- Afficher les tables créées
-- ============================================
SELECT 'Tables créées avec succès!' AS message;
SHOW TABLES;
