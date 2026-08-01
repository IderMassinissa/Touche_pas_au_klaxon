<?php

namespace App\Controllers;

use App\Core\Flash;
use App\Core\Session;
use App\Models\Agence;
use PDOException;

class AdminAgenceController
{
  public function index(): string
  {
    $agenceModel = new Agence();
    $agences = $agenceModel->getAll();

    ob_start();
    require __DIR__ . '/../Views/admin/agences.php';
    return ob_get_clean();
  }

  public function create(): void
  {
    $nom = trim($_POST['nom_agence'] ?? '');

    if ($nom === '') {
      Flash::set("Le nom de l'agence est requis.");
      header('Location: /admin/agences');
      exit;
    }

    $agenceModel = new Agence();
    $agenceModel->create($nom);

    Flash::set('Agence créée.');
    header('Location: /admin/agences');
    exit;
  }

  public function update(int $id): void
  {
    $nom = trim($_POST['nom_agence'] ?? '');

    if ($nom === '') {
      Flash::set("Le nom de l'agence est requis.");
      header('Location: /admin/agences');
      exit;
    }

    $agenceModel = new Agence();
    $agenceModel->update($id, $nom);

    Flash::set('Agence modifiée.');
    header('Location: /admin/agences');
    exit;
  }

  public function delete(int $id): void
  {
    $agenceModel = new Agence();

    try {
      $agenceModel->delete($id);
      Flash::set('Agence supprimée.');
    } catch (PDOException $e) {
      Flash::set('Impossible de supprimer cette agence : elle est utilisée par au moins un trajet.');
    }

    header('Location: /admin/agences');
    exit;
  }
}