<?php

namespace App\Controllers;

use App\Core\Flash;
use App\Models\Trajet;

class AdminTrajetController
{
  public function index(): string
  {
    $trajetModel = new Trajet();
    $trajets = $trajetModel->getAllAvecDetails();

    ob_start();
    require __DIR__ . '/../Views/admin/trajets.php';
    return ob_get_clean();
  }

  public function delete(int $id): void
  {
    $trajetModel = new Trajet();
    $trajetModel->delete($id);

    Flash::set('Le trajet a été supprimé.');
    header('Location: /admin/trajets');
    exit;
  }
}