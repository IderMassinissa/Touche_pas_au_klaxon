CREATE DATABASE IF NOT EXISTS touche_pas_au_klaxon
    CHARACTER SET utf8mb4
    COLLATE utf8mb4_unicode_ci;

USE touche_pas_au_klaxon;

CREATE TABLE agence (
    id_agence INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    nom_agence VARCHAR(100) NOT NULL UNIQUE
) ENGINE=InnoDB;

CREATE TABLE utilisateur (
    id_utilisateur INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    nom VARCHAR(100) NOT NULL,
    prenom VARCHAR(100) NOT NULL,
    telephone VARCHAR(20) NOT NULL,
    email VARCHAR(150) NOT NULL UNIQUE,
    mot_de_passe VARCHAR(255) NOT NULL,
    est_admin TINYINT(1) NOT NULL DEFAULT 0
) ENGINE=InnoDB;

CREATE TABLE trajet (
    id_trajet INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    date_heure_depart DATETIME NOT NULL,
    date_heure_arrivee DATETIME NOT NULL,
    nb_places_total TINYINT UNSIGNED NOT NULL,
    nb_places_disponibles TINYINT UNSIGNED NOT NULL,
    id_utilisateur INT UNSIGNED NOT NULL,
    id_agence_depart INT UNSIGNED NOT NULL,
    id_agence_arrivee INT UNSIGNED NOT NULL,

    CONSTRAINT fk_trajet_utilisateur
        FOREIGN KEY (id_utilisateur) REFERENCES utilisateur(id_utilisateur)
        ON DELETE CASCADE,

    CONSTRAINT fk_trajet_agence_depart
        FOREIGN KEY (id_agence_depart) REFERENCES agence(id_agence)
        ON DELETE RESTRICT,

    CONSTRAINT fk_trajet_agence_arrivee
        FOREIGN KEY (id_agence_arrivee) REFERENCES agence(id_agence)
        ON DELETE RESTRICT,

    CONSTRAINT chk_agences_differentes
        CHECK (id_agence_depart <> id_agence_arrivee),

    CONSTRAINT chk_arrivee_apres_depart
        CHECK (date_heure_arrivee > date_heure_depart),

    CONSTRAINT chk_places_coherentes
        CHECK (nb_places_disponibles <= nb_places_total)
) ENGINE=InnoDB;