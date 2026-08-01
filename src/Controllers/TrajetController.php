<?php

namespace App\Controllers;

use App\Core\Flash;
use App\Core\Session;
use App\Models\Agence;
use App\Models\Trajet;
use DateTime;

class TrajetController
{
  public function details(int $id): void
  {
    header('Content-Type: application/json');

    $trajetModel = new Trajet();
    $trajet = $trajetModel->getTrajetAvecAuteur($id);

    if (!$trajet) {
      http_response_code(404);
      echo json_encode(['error' => 'Trajet introuvable']);
      exit;
    }

    echo json_encode($trajet);
    exit;
  }

  public function showCreateForm(): string
  {
    $agenceModel = new Agence();
    $agences = $agenceModel->getAll();
    $error = Session::get('create_error');
    Session::remove('create_error');

    ob_start();
    require __DIR__ . '/../Views/trajet/create.php';
    return ob_get_clean();
  }

  public function create(): void
  {
    $idAgenceDepart = (int) ($_POST['id_agence_depart'] ?? 0);
    $idAgenceArrivee = (int) ($_POST['id_agence_arrivee'] ?? 0);
    $dateDepart = $_POST['date_heure_depart'] ?? '';
    $dateArrivee = $_POST['date_heure_arrivee'] ?? '';
    $nbPlaces = (int) ($_POST['nb_places_total'] ?? 0);

    // Contrôles de cohérence
    if ($idAgenceDepart === $idAgenceArrivee) {
      Session::set('create_error', "L'agence de départ et l'agence d'arrivée doivent être différentes.");
      header('Location: /trajet/create');
      exit;
    }

    try {
      $depart = new DateTime($dateDepart);
      $arrivee = new DateTime($dateArrivee);
    } catch (\Exception $e) {
      Session::set('create_error', 'Dates invalides.');
      header('Location: /trajet/create');
      exit;
    }

    if ($arrivee <= $depart) {
      Session::set('create_error', "La date d'arrivée doit être postérieure à la date de départ.");
      header('Location: /trajet/create');
      exit;
    }

    if ($nbPlaces < 1) {
      Session::set('create_error', 'Le nombre de places doit être supérieur à 0.');
      header('Location: /trajet/create');
      exit;
    }

    $trajetModel = new Trajet();
    $trajetModel->create([
      'date_heure_depart' => $depart->format('Y-m-d H:i:s'),
      'date_heure_arrivee' => $arrivee->format('Y-m-d H:i:s'),
      'nb_places_total' => $nbPlaces,
      'id_utilisateur' => Session::get('user_id'),
      'id_agence_depart' => $idAgenceDepart,
      'id_agence_arrivee' => $idAgenceArrivee,
    ]);

    Flash::set('Le trajet a été créé.');
    header('Location: /');
    exit;
  }
}