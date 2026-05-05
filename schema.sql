-- Base pour la plateforme « Demande de compte Moodle » (XAMPP / phpMyAdmin)
-- Importer ce fichier ou exécuter les commandes dans MySQL.

CREATE DATABASE IF NOT EXISTS moodle_compte
  CHARACTER SET utf8mb4
  COLLATE utf8mb4_unicode_ci;

USE moodle_compte;

CREATE TABLE IF NOT EXISTS demandes_moodle (
  id INT UNSIGNED NOT NULL AUTO_INCREMENT,
  nom VARCHAR(120) NOT NULL,
  prenom VARCHAR(120) NOT NULL,
  date_naissance DATE NOT NULL,
  numero_inscription VARCHAR(80) NOT NULL,
  faculte VARCHAR(120) NOT NULL,
  departement VARCHAR(120) NOT NULL,
  cree_le DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (id),
  KEY idx_numero_inscription (numero_inscription),
  KEY idx_cree_le (cree_le)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
