<?php

namespace App\Models;

use App\Config\Database;
use PDO;

class Agence
{
  /**
   * @return array<int, array<string, mixed>>
   */
  public function getAll(): array
  {
    $pdo = Database::getConnection();
    $stmt = $pdo->query('SELECT id_agence, nom_agence FROM agence ORDER BY nom_agence ASC');

    return $stmt->fetchAll(PDO::FETCH_ASSOC);
  }
}