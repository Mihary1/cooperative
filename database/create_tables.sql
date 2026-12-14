CREATE DATABASE IF NOT EXISTS cooperative
    CHARACTER SET utf8mb4
    COLLATE utf8mb4_unicode_ci;

USE cooperative;

SET FOREIGN_KEY_CHECKS = 0;

DROP VIEW IF EXISTS v_salaire_journalier;
DROP VIEW IF EXISTS v_tournee;

DROP TABLE IF EXISTS tournee;
DROP TABLE IF EXISTS affectation;
DROP TABLE IF EXISTS panne;
DROP TABLE IF EXISTS versement_minimum;
DROP TABLE IF EXISTS parametre_salaire;
DROP TABLE IF EXISTS trajet;
DROP TABLE IF EXISTS zone;
DROP TABLE IF EXISTS depot;
DROP TABLE IF EXISTS livreur;
DROP TABLE IF EXISTS moto;

SET FOREIGN_KEY_CHECKS = 1;

CREATE TABLE moto (
    id INT UNSIGNED NOT NULL AUTO_INCREMENT,
    immatriculation VARCHAR(30) NOT NULL,
    marque VARCHAR(80) NULL,
    PRIMARY KEY (id),
    UNIQUE KEY uq_moto_immatriculation (immatriculation)
) ENGINE=InnoDB;

CREATE TABLE livreur (
    id INT UNSIGNED NOT NULL AUTO_INCREMENT,
    nom VARCHAR(120) NOT NULL,
    telephone VARCHAR(30) NULL,
    PRIMARY KEY (id)
) ENGINE=InnoDB;

CREATE TABLE depot (
    id INT UNSIGNED NOT NULL AUTO_INCREMENT,
    nom VARCHAR(120) NOT NULL,
    PRIMARY KEY (id),
    UNIQUE KEY uq_depot_nom (nom)
) ENGINE=InnoDB;

CREATE TABLE zone (
    id INT UNSIGNED NOT NULL AUTO_INCREMENT,
    nom VARCHAR(120) NOT NULL,
    PRIMARY KEY (id),
    UNIQUE KEY uq_zone_nom (nom)
) ENGINE=InnoDB;

CREATE TABLE trajet (
    id INT UNSIGNED NOT NULL AUTO_INCREMENT,
    depot_id INT UNSIGNED NOT NULL,
    zone_id INT UNSIGNED NOT NULL,
    distance_km DECIMAL(8, 2) NOT NULL,
    PRIMARY KEY (id),
    UNIQUE KEY uq_trajet_depot_zone (depot_id, zone_id),
    CONSTRAINT chk_trajet_distance CHECK (distance_km > 0),
    CONSTRAINT fk_trajet_depot FOREIGN KEY (depot_id) REFERENCES depot (id),
    CONSTRAINT fk_trajet_zone FOREIGN KEY (zone_id) REFERENCES zone (id)
) ENGINE=InnoDB;

CREATE TABLE affectation (
    id INT UNSIGNED NOT NULL AUTO_INCREMENT,
    date_jour DATE NOT NULL,
    moto_id INT UNSIGNED NOT NULL,
    livreur_id INT UNSIGNED NOT NULL,
    PRIMARY KEY (id),
    UNIQUE KEY uq_affectation_moto_jour (date_jour, moto_id),
    UNIQUE KEY uq_affectation_livreur_jour (date_jour, livreur_id),
    CONSTRAINT fk_affectation_moto FOREIGN KEY (moto_id) REFERENCES moto (id),
    CONSTRAINT fk_affectation_livreur FOREIGN KEY (livreur_id) REFERENCES livreur (id)
) ENGINE=InnoDB;

CREATE TABLE tournee (
    id INT UNSIGNED NOT NULL AUTO_INCREMENT,
    affectation_id INT UNSIGNED NOT NULL,
    trajet_id INT UNSIGNED NOT NULL,
    date_debut DATETIME NOT NULL,
    date_fin DATETIME NOT NULL,
    recette DECIMAL(12, 2) NOT NULL DEFAULT 0,
    carburant DECIMAL(12, 2) NOT NULL DEFAULT 0,
    PRIMARY KEY (id),
    KEY ix_tournee_affectation (affectation_id),
    KEY ix_tournee_trajet (trajet_id),
    CONSTRAINT chk_tournee_dates CHECK (date_fin > date_debut),
    CONSTRAINT chk_tournee_recette CHECK (recette >= 0),
    CONSTRAINT chk_tournee_carburant CHECK (carburant >= 0),
    CONSTRAINT fk_tournee_affectation FOREIGN KEY (affectation_id) REFERENCES affectation (id),
    CONSTRAINT fk_tournee_trajet FOREIGN KEY (trajet_id) REFERENCES trajet (id)
) ENGINE=InnoDB;

CREATE TABLE panne (
    id INT UNSIGNED NOT NULL AUTO_INCREMENT,
    moto_id INT UNSIGNED NOT NULL,
    date_debut DATE NOT NULL,
    date_fin DATE NOT NULL,
    description VARCHAR(255) NULL,
    PRIMARY KEY (id),
    KEY ix_panne_moto_dates (moto_id, date_debut, date_fin),
    CONSTRAINT chk_panne_dates CHECK (date_fin >= date_debut),
    CONSTRAINT fk_panne_moto FOREIGN KEY (moto_id) REFERENCES moto (id)
) ENGINE=InnoDB;

CREATE TABLE parametre_salaire (
    id INT UNSIGNED NOT NULL AUTO_INCREMENT,
    date_application DATE NOT NULL,
    taux_haut DECIMAL(5, 2) NOT NULL,
    taux_bas DECIMAL(5, 2) NOT NULL,
    PRIMARY KEY (id),
    UNIQUE KEY uq_parametre_salaire_date (date_application),
    CONSTRAINT chk_parametre_taux_haut CHECK (taux_haut BETWEEN 0 AND 100),
    CONSTRAINT chk_parametre_taux_bas CHECK (taux_bas BETWEEN 0 AND 100)
) ENGINE=InnoDB;

CREATE TABLE versement_minimum (
    id INT UNSIGNED NOT NULL AUTO_INCREMENT,
    moto_id INT UNSIGNED NOT NULL,
    date_application DATE NOT NULL,
    montant DECIMAL(12, 2) NOT NULL,
    PRIMARY KEY (id),
    UNIQUE KEY uq_versement_minimum_moto_date (moto_id, date_application),
    CONSTRAINT chk_versement_minimum_montant CHECK (montant >= 0),
    CONSTRAINT fk_versement_minimum_moto FOREIGN KEY (moto_id) REFERENCES moto (id)
) ENGINE=InnoDB;

CREATE VIEW v_tournee AS
SELECT
    t.id,
    a.date_jour,
    m.id AS moto_id,
    m.immatriculation,
    l.id AS livreur_id,
    l.nom AS livreur,
    d.nom AS depot,
    z.nom AS zone,
    tr.distance_km * 2 AS km,
    t.date_debut,
    t.date_fin,
    t.recette,
    t.carburant,
    t.recette - t.carburant AS benefice
FROM tournee AS t
JOIN affectation AS a ON a.id = t.affectation_id
JOIN moto AS m ON m.id = a.moto_id
JOIN livreur AS l ON l.id = a.livreur_id
JOIN trajet AS tr ON tr.id = t.trajet_id
JOIN depot AS d ON d.id = tr.depot_id
JOIN zone AS z ON z.id = tr.zone_id;

CREATE VIEW v_salaire_journalier AS
SELECT
    calculs.*,
    CASE
        WHEN calculs.versement >= calculs.versement_min THEN calculs.taux_haut
        ELSE calculs.taux_bas
    END AS taux_applique,
    ROUND(
        calculs.versement *
        CASE
            WHEN calculs.versement >= calculs.versement_min THEN calculs.taux_haut
            ELSE calculs.taux_bas
        END / 100,
        2
    ) AS salaire
FROM (
    SELECT
        a.date_jour,
        l.nom AS livreur,
        m.immatriculation,
        COALESCE((
            SELECT SUM(t.recette)
            FROM tournee AS t
            WHERE t.affectation_id = a.id
        ), 0) AS versement,
        COALESCE((
            SELECT vm.montant
            FROM versement_minimum AS vm
            WHERE vm.moto_id = a.moto_id
              AND vm.date_application <= a.date_jour
            ORDER BY vm.date_application DESC
            LIMIT 1
        ), 0) AS versement_min,
        (
            SELECT p.taux_haut
            FROM parametre_salaire AS p
            WHERE p.date_application <= a.date_jour
            ORDER BY p.date_application DESC
            LIMIT 1
        ) AS taux_haut,
        (
            SELECT p.taux_bas
            FROM parametre_salaire AS p
            WHERE p.date_application <= a.date_jour
            ORDER BY p.date_application DESC
            LIMIT 1
        ) AS taux_bas
    FROM affectation AS a
    JOIN livreur AS l ON l.id = a.livreur_id
    JOIN moto AS m ON m.id = a.moto_id
) AS calculs;
