<?php

namespace App\Models;

use App\Config\Database;
use PDO;

class Trajet
{
    /**
     * Récupère les trajets à venir ayant encore des places disponibles,
     * triés par date de départ croissante.
     *
     * @return array<int, array<string, mixed>>
     */
    public function getTrajetsDisponibles(): array
    {
        $pdo = Database::getConnection();

        $sql = 'SELECT
                    t.id_trajet,
                    t.date_heure_depart,
                    t.date_heure_arrivee,
                    t.nb_places_disponibles,
                    t.id_utilisateur,
                    ad.nom_agence AS agence_depart,
                    aa.nom_agence AS agence_arrivee
                FROM trajet t
                INNER JOIN agence ad ON t.id_agence_depart = ad.id_agence
                INNER JOIN agence aa ON t.id_agence_arrivee = aa.id_agence
                WHERE t.date_heure_depart > NOW()
                AND t.nb_places_disponibles > 0
                ORDER BY t.date_heure_depart ASC';

        $stmt = $pdo->query($sql);

        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
    /**
     * Récupère un trajet avec les informations de son auteur.
     */
    public function getTrajetAvecAuteur(int $idTrajet): array|false
    {
        $pdo = Database::getConnection();

        $sql = 'SELECT
                t.id_trajet,
                t.nb_places_total,
                u.nom,
                u.prenom,
                u.telephone,
                u.email
            FROM trajet t
            INNER JOIN utilisateur u ON t.id_utilisateur = u.id_utilisateur
            WHERE t.id_trajet = :id';

        $stmt = $pdo->prepare($sql);
        $stmt->execute(['id' => $idTrajet]);

        return $stmt->fetch(PDO::FETCH_ASSOC);
    }
    /**
     * Crée un nouveau trajet.
     *
     * @return int L'id du trajet créé
     */
    public function create(array $data): int
    {
        $pdo = Database::getConnection();

        $sql = 'INSERT INTO trajet
            (date_heure_depart, date_heure_arrivee, nb_places_total, nb_places_disponibles,
             id_utilisateur, id_agence_depart, id_agence_arrivee)
            VALUES (:depart, :arrivee, :total, :dispo, :user, :agence_depart, :agence_arrivee)';

        $stmt = $pdo->prepare($sql);
        $stmt->execute([
            'depart' => $data['date_heure_depart'],
            'arrivee' => $data['date_heure_arrivee'],
            'total' => $data['nb_places_total'],
            'dispo' => $data['nb_places_total'],
            'user' => $data['id_utilisateur'],
            'agence_depart' => $data['id_agence_depart'],
            'agence_arrivee' => $data['id_agence_arrivee'],
        ]);

        return (int) $pdo->lastInsertId();
    }
    /**
     * Récupère un trajet brut (pour préremplir le formulaire d'édition).
     */
    public function find(int $idTrajet): array|false
    {
        $pdo = Database::getConnection();
        $stmt = $pdo->prepare('SELECT * FROM trajet WHERE id_trajet = :id');
        $stmt->execute(['id' => $idTrajet]);

        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    /**
     * Met à jour un trajet existant.
     */
    public function update(int $idTrajet, array $data): void
    {
        $pdo = Database::getConnection();

        $sql = 'UPDATE trajet SET
                date_heure_depart = :depart,
                date_heure_arrivee = :arrivee,
                nb_places_total = :total,
                id_agence_depart = :agence_depart,
                id_agence_arrivee = :agence_arrivee
            WHERE id_trajet = :id';

        $stmt = $pdo->prepare($sql);
        $stmt->execute([
            'depart' => $data['date_heure_depart'],
            'arrivee' => $data['date_heure_arrivee'],
            'total' => $data['nb_places_total'],
            'agence_depart' => $data['id_agence_depart'],
            'agence_arrivee' => $data['id_agence_arrivee'],
            'id' => $idTrajet,
        ]);
    }

    /**
     * Supprime un trajet.
     */
    public function delete(int $idTrajet): void
    {
        $pdo = Database::getConnection();
        $stmt = $pdo->prepare('DELETE FROM trajet WHERE id_trajet = :id');
        $stmt->execute(['id' => $idTrajet]);
    }
    /**
     * Récupère tous les trajets (y compris passés/complets), pour l'admin.
     *
     * @return array<int, array<string, mixed>>
     */
    public function getAllAvecDetails(): array
    {
        $pdo = Database::getConnection();

        $sql = 'SELECT
                t.id_trajet,
                t.date_heure_depart,
                t.date_heure_arrivee,
                t.nb_places_total,
                t.nb_places_disponibles,
                ad.nom_agence AS agence_depart,
                aa.nom_agence AS agence_arrivee,
                u.nom AS auteur_nom,
                u.prenom AS auteur_prenom
            FROM trajet t
            INNER JOIN agence ad ON t.id_agence_depart = ad.id_agence
            INNER JOIN agence aa ON t.id_agence_arrivee = aa.id_agence
            INNER JOIN utilisateur u ON t.id_utilisateur = u.id_utilisateur
            ORDER BY t.date_heure_depart DESC';

        $stmt = $pdo->query($sql);

        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
}