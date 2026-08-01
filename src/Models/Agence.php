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

  public function find(int $id): array|false
  {
    $pdo = Database::getConnection();
    $stmt = $pdo->prepare('SELECT * FROM agence WHERE id_agence = :id');
    $stmt->execute(['id' => $id]);

    return $stmt->fetch(PDO::FETCH_ASSOC);
  }

  public function create(string $nomAgence): int
  {
    $pdo = Database::getConnection();
    $stmt = $pdo->prepare('INSERT INTO agence (nom_agence) VALUES (:nom)');
    $stmt->execute(['nom' => $nomAgence]);

    return (int) $pdo->lastInsertId();
  }

  public function update(int $id, string $nomAgence): void
  {
    $pdo = Database::getConnection();
    $stmt = $pdo->prepare('UPDATE agence SET nom_agence = :nom WHERE id_agence = :id');
    $stmt->execute(['nom' => $nomAgence, 'id' => $id]);
  }

  public function delete(int $id): void
  {
    $pdo = Database::getConnection();
    $stmt = $pdo->prepare('DELETE FROM agence WHERE id_agence = :id');
    $stmt->execute(['id' => $id]);
  }
}