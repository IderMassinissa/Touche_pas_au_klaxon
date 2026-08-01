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

    $error = $this->validateTrajetInput($idAgenceDepart, $idAgenceArrivee, $dateDepart, $dateArrivee, $nbPlaces);

    if ($error !== null) {
      Session::set('create_error', $error);
      header('Location: /trajet/create');
      exit;
    }

    $depart = new DateTime($dateDepart);
    $arrivee = new DateTime($dateArrivee);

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

  public function showEditForm(int $id): string
  {
    $trajetModel = new Trajet();
    $trajet = $trajetModel->find($id);

    if (!$trajet || (int) $trajet['id_utilisateur'] !== (int) Session::get('user_id')) {
      header('Location: /');
      exit;
    }

    $agenceModel = new Agence();
    $agences = $agenceModel->getAll();
    $error = Session::get('edit_error');
    Session::remove('edit_error');

    ob_start();
    require __DIR__ . '/../Views/trajet/edit.php';
    return ob_get_clean();
  }

  public function update(int $id): void
  {
    $trajetModel = new Trajet();
    $trajet = $trajetModel->find($id);

    if (!$trajet || (int) $trajet['id_utilisateur'] !== (int) Session::get('user_id')) {
      header('Location: /');
      exit;
    }

    $idAgenceDepart = (int) ($_POST['id_agence_depart'] ?? 0);
    $idAgenceArrivee = (int) ($_POST['id_agence_arrivee'] ?? 0);
    $dateDepart = $_POST['date_heure_depart'] ?? '';
    $dateArrivee = $_POST['date_heure_arrivee'] ?? '';
    $nbPlaces = (int) ($_POST['nb_places_total'] ?? 0);

    $error = $this->validateTrajetInput($idAgenceDepart, $idAgenceArrivee, $dateDepart, $dateArrivee, $nbPlaces);

    if ($error !== null) {
      Session::set('edit_error', $error);
      header('Location: /trajet/' . $id . '/edit');
      exit;
    }

    $depart = new DateTime($dateDepart);
    $arrivee = new DateTime($dateArrivee);

    $trajetModel->update($id, [
      'date_heure_depart' => $depart->format('Y-m-d H:i:s'),
      'date_heure_arrivee' => $arrivee->format('Y-m-d H:i:s'),
      'nb_places_total' => $nbPlaces,
      'id_agence_depart' => $idAgenceDepart,
      'id_agence_arrivee' => $idAgenceArrivee,
    ]);

    Flash::set('Le trajet a été modifié.');
    header('Location: /');
    exit;
  }

  public function delete(int $id): void
  {
    $trajetModel = new Trajet();
    $trajet = $trajetModel->find($id);

    if (!$trajet || (int) $trajet['id_utilisateur'] !== (int) Session::get('user_id')) {
      header('Location: /');
      exit;
    }

    $trajetModel->delete($id);

    Flash::set('Le trajet a été supprimé.');
    header('Location: /');
    exit;
  }

  /**
   * Valide les contrôles de cohérence communs à la création et la modification.
   */
  private function validateTrajetInput(
    int $idAgenceDepart,
    int $idAgenceArrivee,
    string $dateDepart,
    string $dateArrivee,
    int $nbPlaces
  ): ?string {
    if ($idAgenceDepart === $idAgenceArrivee) {
      return "L'agence de départ et l'agence d'arrivée doivent être différentes.";
    }

    try {
      $depart = new DateTime($dateDepart);
      $arrivee = new DateTime($dateArrivee);
    } catch (\Exception $e) {
      return 'Dates invalides.';
    }

    if ($arrivee <= $depart) {
      return "La date d'arrivée doit être postérieure à la date de départ.";
    }

    if ($nbPlaces < 1) {
      return 'Le nombre de places doit être supérieur à 0.';
    }

    return null;
  }
}