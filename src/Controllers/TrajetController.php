<?php

namespace App\Controllers;

use App\Models\Trajet;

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
}