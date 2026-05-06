-- ==============================================================
--  Plateforme de Cours en Ligne
--  Basé sur les diagrammes : cas d'utilisation + classes
--  Compatible XAMPP / MySQL 5.7+
-- ==============================================================

CREATE DATABASE IF NOT EXISTS `plateforme_cours`
  CHARACTER SET utf8mb4
  COLLATE utf8mb4_unicode_ci;

USE `plateforme_cours`;

-- ==============================================================
-- 1. TABLE : users  (Classe "utilisateur" du diagramme de classes)
--    +id, +motdepasse, +statu: enum, +nbtentative: int
--    +saisirID(), +réssayerConn()
--    Rôles (diagramme cas d'utilisation) : etudiant | enseignant | admin
-- ==============================================================
CREATE TABLE `users` (
  `id`                  BIGINT UNSIGNED  NOT NULL AUTO_INCREMENT,
  `name`                VARCHAR(100)     NOT NULL,
  `email`               VARCHAR(150)     NOT NULL UNIQUE,
  `email_verified_at`   TIMESTAMP        NULL,
  `password`            VARCHAR(255)     NOT NULL,                  -- motdepasse
  `role`                ENUM('etudiant','enseignant','admin')
                        NOT NULL DEFAULT 'etudiant',
  `statu`               ENUM('actif','suspendu','inactif')          -- statu: enum
                        NOT NULL DEFAULT 'actif',
  `nbtentative`         INT              NOT NULL DEFAULT 0,        -- nbtentative: int
  `remember_token`      VARCHAR(100)     NULL,
  `created_at`          TIMESTAMP        NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at`          TIMESTAMP        NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- ==============================================================
-- 2. TABLE : sessions  (Classe "session" du diagramme de classes)
--    +idSession, +token, +dateEx, +statu: enum
--    +enregistrer(), +coinirmer()
-- ==============================================================
CREATE TABLE `sessions` (
  `id`              VARCHAR(255)     NOT NULL,                      -- idSession: string
  `user_id`         BIGINT UNSIGNED  NULL,
  `token`           VARCHAR(255)     NULL,                          -- token: string
  `date_expiration` TIMESTAMP        NULL,                          -- dateEx: date
  `statut_session`  ENUM('active','expiree','revoquee')
                    NOT NULL DEFAULT 'active',                      -- statu: enum
  `ip_address`      VARCHAR(45)      NULL,
  `user_agent`      TEXT             NULL,
  `payload`         LONGTEXT         NOT NULL,
  `last_activity`   INT              NOT NULL,
  PRIMARY KEY (`id`),
  KEY `sessions_user_id_index` (`user_id`),
  CONSTRAINT `fk_sessions_user`
    FOREIGN KEY (`user_id`) REFERENCES `users` (`id`)
    ON DELETE SET NULL ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- ==============================================================
-- 3. TABLE : cours
--    Diagramme cas d'utilisation - enseignant :
--      gérer cours → ajouter cours | modifier cours
--                    supprimer cours | consulter cours
--    Diagramme cas d'utilisation - etudiant :
--      consulter cours | s'inscrire au cours
-- ==============================================================
CREATE TABLE `cours` (
  `id`            BIGINT UNSIGNED  NOT NULL AUTO_INCREMENT,
  `titre`         VARCHAR(255)     NOT NULL,
  `description`   TEXT             NULL,
  `niveau`        VARCHAR(30)      NOT NULL DEFAULT 'debutant',
  `prix`          DECIMAL(8,2)     NOT NULL DEFAULT 0.00,
  `publie`        TINYINT(1)       NOT NULL DEFAULT 0,
  `enseignant_id` BIGINT UNSIGNED  NOT NULL,
  `created_at`    TIMESTAMP        NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at`    TIMESTAMP        NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `fk_cours_enseignant` (`enseignant_id`),
  CONSTRAINT `fk_cours_enseignant`
    FOREIGN KEY (`enseignant_id`) REFERENCES `users` (`id`)
    ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- ==============================================================
-- 4. TABLE : inscriptions  (s'inscrire au cours + obtenir certificat)
--    Diagramme cas d'utilisation - etudiant :
--      s'inscrire au cours  (<<include>> s'authentifier)
--      obtenir certificat   (<<extend>>  consulter cours)
-- ==============================================================
CREATE TABLE `inscriptions` (
  `id`                BIGINT UNSIGNED  NOT NULL AUTO_INCREMENT,
  `etudiant_id`       BIGINT UNSIGNED  NOT NULL,
  `cours_id`          BIGINT UNSIGNED  NOT NULL,
  `date_inscription`  DATE             NOT NULL,
  `statut`            ENUM('en_cours','termine','abandonne')
                      NOT NULL DEFAULT 'en_cours',
  `certificat_obtenu` TINYINT(1)       NOT NULL DEFAULT 0,        -- obtenir certificat
  `created_at`        TIMESTAMP        NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at`        TIMESTAMP        NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uq_etudiant_cours` (`etudiant_id`, `cours_id`),
  CONSTRAINT `fk_inscriptions_etudiant`
    FOREIGN KEY (`etudiant_id`) REFERENCES `users` (`id`)
    ON DELETE CASCADE ON UPDATE CASCADE,
  CONSTRAINT `fk_inscriptions_cours`
    FOREIGN KEY (`cours_id`) REFERENCES `cours` (`id`)
    ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- ==============================================================
-- 5. TABLE : quiz  (faire quiz)
--    Diagramme cas d'utilisation - etudiant :
--      faire quiz  (<<include>> s'authentifier)
-- ==============================================================
CREATE TABLE `quiz` (
  `id`           BIGINT UNSIGNED  NOT NULL AUTO_INCREMENT,
  `titre`        VARCHAR(255)     NOT NULL,
  `note_passage` INT              NOT NULL DEFAULT 10,
  `cours_id`     BIGINT UNSIGNED  NOT NULL,
  `created_at`   TIMESTAMP        NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at`   TIMESTAMP        NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  CONSTRAINT `fk_quiz_cours`
    FOREIGN KEY (`cours_id`) REFERENCES `cours` (`id`)
    ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- ==============================================================
-- 6. TABLE : resultats_quiz
-- ==============================================================
CREATE TABLE `resultats_quiz` (
  `id`           BIGINT UNSIGNED  NOT NULL AUTO_INCREMENT,
  `etudiant_id`  BIGINT UNSIGNED  NOT NULL,
  `quiz_id`      BIGINT UNSIGNED  NOT NULL,
  `note`         INT              NOT NULL,
  `reussi`       TINYINT(1)       NOT NULL DEFAULT 0,
  `date_passage` TIMESTAMP        NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `created_at`   TIMESTAMP        NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at`   TIMESTAMP        NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  CONSTRAINT `fk_resultats_etudiant`
    FOREIGN KEY (`etudiant_id`) REFERENCES `users` (`id`)
    ON DELETE CASCADE ON UPDATE CASCADE,
  CONSTRAINT `fk_resultats_quiz`
    FOREIGN KEY (`quiz_id`) REFERENCES `quiz` (`id`)
    ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- ==============================================================
-- 7. TABLE : password_reset_tokens (Laravel standard)
-- ==============================================================
CREATE TABLE `password_reset_tokens` (
  `email`      VARCHAR(150)  NOT NULL,
  `token`      VARCHAR(255)  NOT NULL,
  `created_at` TIMESTAMP     NULL,
  PRIMARY KEY (`email`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- ==============================================================
-- 8. DONNÉES DE TEST
-- ==============================================================

-- Utilisateurs (password = "password" hashé bcrypt)
-- Rôle admin
INSERT INTO `users` (`name`, `email`, `password`, `role`, `statu`) VALUES
('Admin Système',     'admin@cours.tn',      '$2y$12$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'admin',      'actif'),
('Ali Enseignant',    'enseignant@cours.tn', '$2y$12$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'enseignant', 'actif'),
('Sana Etudiante',   'etudiant@cours.tn',  '$2y$12$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'etudiant',   'actif'),
('Yassine Etudiant', 'yassine@cours.tn',   '$2y$12$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'etudiant',   'actif');

-- Cours créés par l'enseignant (id=2)
INSERT INTO `cours` (`titre`, `description`, `niveau`, `prix`, `publie`, `enseignant_id`) VALUES
('Introduction à Laravel',   'Apprenez les bases du framework Laravel',        'debutant',      0.00,  1, 2),
('PHP Orienté Objet',        'Maîtrisez la POO avec PHP 8',                   'intermediaire', 49.00, 1, 2),
('JavaScript Moderne (ES6+)','Variables, fonctions, promesses et async/await', 'debutant',      0.00,  1, 2),
('Bases de données MySQL',   'Conception, SQL et optimisation',               'intermediaire', 29.00, 1, 2);

-- Inscriptions (etudiant id=3 et id=4)
INSERT INTO `inscriptions` (`etudiant_id`, `cours_id`, `date_inscription`, `statut`, `certificat_obtenu`) VALUES
(3, 1, CURDATE(), 'en_cours', 0),
(3, 3, CURDATE(), 'termine',  1),
(4, 1, CURDATE(), 'en_cours', 0),
(4, 2, CURDATE(), 'en_cours', 0);

-- Quiz
INSERT INTO `quiz` (`titre`, `note_passage`, `cours_id`) VALUES
('Quiz Laravel - Bases',     12, 1),
('Quiz JavaScript - ES6',    10, 3),
('Quiz PHP POO - Concepts',  12, 2);

-- Résultats quiz
INSERT INTO `resultats_quiz` (`etudiant_id`, `quiz_id`, `note`, `reussi`, `date_passage`) VALUES
(3, 2, 15, 1, NOW()),
(4, 1, 14, 1, NOW());
