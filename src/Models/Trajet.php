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
}