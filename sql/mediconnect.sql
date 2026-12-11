-- =====================================================================
-- MEDICONNECT - database, tables and SQL accounts (task 2.7, Yvon)
-- MariaDB 11.8 - run as root:  mariadb -u root -p < mediconnect.sql
-- Replace __APP_PWD__ and __DBA_PWD__ with nano BEFORE running.
-- Never commit the real passwords to Git.
-- =====================================================================

CREATE DATABASE IF NOT EXISTS mediconnect
  CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE mediconnect;

-- ---------------------------------------------------------------------
-- 1. Applications (one row per candidate, fields of the specification)
-- ---------------------------------------------------------------------
CREATE TABLE IF NOT EXISTS candidatures (
  id              INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  nom             VARCHAR(100) NOT NULL,
  prenom          VARCHAR(100) NOT NULL,
  date_naissance  DATE         NOT NULL,
  lieu_naissance  VARCHAR(100) NOT NULL,
  diplome         VARCHAR(50)  NOT NULL,
  adresse         VARCHAR(255) NOT NULL,
  email           VARCHAR(254) NOT NULL,
  nir             VARCHAR(15)  NOT NULL,   -- social security number (sensitive)
  telephone       VARCHAR(20)  NOT NULL,
  cv_fichier      VARCHAR(64)  NOT NULL,   -- random file name, stored outside web root
  date_depot      DATETIME     NOT NULL DEFAULT CURRENT_TIMESTAMP,
  INDEX idx_date_depot (date_depot)        -- used by the retention purge
) ENGINE=InnoDB;

-- ---------------------------------------------------------------------
-- 2. Application users (HR, Admin) - passwords hashed with password_hash()
-- ---------------------------------------------------------------------
CREATE TABLE IF NOT EXISTS utilisateurs (
  id              INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  login           VARCHAR(50)  NOT NULL UNIQUE,
  mot_de_passe    VARCHAR(255) NOT NULL,   -- bcrypt/argon2 hash, never plain text
  role            ENUM('rh','admin') NOT NULL,
  actif           TINYINT(1)   NOT NULL DEFAULT 1,
  date_creation   DATETIME     NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

-- ---------------------------------------------------------------------
-- 3. Audit log: who, what action, which data, when, from which IP
--    Append-only for the application (no UPDATE/DELETE granted).
-- ---------------------------------------------------------------------
CREATE TABLE IF NOT EXISTS journal (
  id              BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  horodatage      DATETIME     NOT NULL DEFAULT CURRENT_TIMESTAMP,
  utilisateur     VARCHAR(50)  NOT NULL,
  action          ENUM('consultation','export','modification','suppression','connexion','echec_connexion','purge') NOT NULL,
  candidature_id  INT UNSIGNED NULL,
  adresse_ip      VARCHAR(45)  NOT NULL,
  INDEX idx_horodatage (horodatage)
) ENGINE=InnoDB;

-- ---------------------------------------------------------------------
-- 4. SQL accounts - localhost only, least privilege
-- ---------------------------------------------------------------------
CREATE USER IF NOT EXISTS 'mediconnect_app'@'localhost' IDENTIFIED BY '__APP_PWD__';
CREATE USER IF NOT EXISTS 'mediconnect_dba'@'localhost' IDENTIFIED BY '__DBA_PWD__';

-- Application: insert applications, read them, delete them (admin role / purge).
-- No UPDATE, no CREATE, no DROP, no ALTER.
GRANT SELECT, INSERT, DELETE ON mediconnect.candidatures TO 'mediconnect_app'@'localhost';
-- Application users: login check + password change
GRANT SELECT, INSERT, UPDATE  ON mediconnect.utilisateurs TO 'mediconnect_app'@'localhost';
-- Audit log: write and read only (cannot erase its own traces)
GRANT SELECT, INSERT          ON mediconnect.journal      TO 'mediconnect_app'@'localhost';

-- SQL administrator: full rights on this database only (not on the server)
GRANT ALL PRIVILEGES ON mediconnect.* TO 'mediconnect_dba'@'localhost';

FLUSH PRIVILEGES;

-- ---------------------------------------------------------------------
-- 5. Retention purge (applications kept 2 years max - CNIL recommendation)
--    Requires the event scheduler:  SET GLOBAL event_scheduler = ON;
-- ---------------------------------------------------------------------
CREATE EVENT IF NOT EXISTS purge_candidatures
  ON SCHEDULE EVERY 1 DAY
  DO DELETE FROM candidatures WHERE date_depot < NOW() - INTERVAL 2 YEAR;

-- ---------------------------------------------------------------------
-- 6. Checks
-- ---------------------------------------------------------------------
SHOW GRANTS FOR 'mediconnect_app'@'localhost';
SHOW GRANTS FOR 'mediconnect_dba'@'localhost';
