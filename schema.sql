-- =============================================
--  BiblioApp — Schéma de base de données
--  Inclut la table emprunts
-- =============================================

CREATE DATABASE IF NOT EXISTS bibliotheque
  CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE bibliotheque;

-- Auteurs
CREATE TABLE IF NOT EXISTS auteurs (
  id          INT AUTO_INCREMENT PRIMARY KEY,
  nom         VARCHAR(100) NOT NULL,
  prenom      VARCHAR(100) NOT NULL,
  nationalite VARCHAR(100)
) ENGINE=InnoDB;

-- Catégories
CREATE TABLE IF NOT EXISTS categories (
  id      INT AUTO_INCREMENT PRIMARY KEY,
  libelle VARCHAR(100) NOT NULL
) ENGINE=InnoDB;

-- Livres
CREATE TABLE IF NOT EXISTS livres (
  id           INT AUTO_INCREMENT PRIMARY KEY,
  titre        VARCHAR(150) NOT NULL,
  isbn         VARCHAR(50),
  annee        INT,
  quantite     INT DEFAULT 1,
  auteur_id    INT,
  categorie_id INT,
  FOREIGN KEY (auteur_id)    REFERENCES auteurs(id)    ON DELETE SET NULL,
  FOREIGN KEY (categorie_id) REFERENCES categories(id) ON DELETE SET NULL
) ENGINE=InnoDB;

-- Emprunts
CREATE TABLE IF NOT EXISTS emprunts (
  id            INT AUTO_INCREMENT PRIMARY KEY,
  livre_id      INT NOT NULL,
  emprunteur    VARCHAR(150) NOT NULL,
  date_emprunt  DATE NOT NULL,
  date_retour   DATE DEFAULT NULL,
  FOREIGN KEY (livre_id) REFERENCES livres(id) ON DELETE CASCADE
) ENGINE=InnoDB;

-- ── Données de démonstration ─────────────────────────────────────────
INSERT INTO categories (libelle) VALUES
  ('Roman'), ('Informatique'), ('Histoire'), ('Sciences'), ('Philosophie');

INSERT INTO auteurs (nom, prenom, nationalite) VALUES
  ('Hugo',    'Victor',   'Française'),
  ('Zola',    'Émile',    'Française'),
  ('Knuth',   'Donald',   'Américaine'),
  ('Tolkien', 'J.R.R.',   'Britannique');

INSERT INTO livres (titre, isbn, annee, quantite, auteur_id, categorie_id) VALUES
  ('Les Misérables',              '978-2-07-040850-4', 1862, 3, 1, 1),
  ('Germinal',                    '978-2-07-041143-6', 1885, 2, 2, 1),
  ('The Art of Computer Programming','978-0-201-89683-1',1968, 1, 3, 2),
  ('Le Seigneur des Anneaux',     '978-2-07-061201-5', 1954, 4, 4, 1);
