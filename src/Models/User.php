<?php

namespace App\Models;

use App\Config\Database;
use PDO;

class User
{
    public function findByEmail(string $email): array|false
    {
        $pdo = Database::getConnection();

        $stmt = $pdo->prepare('SELECT * FROM utilisateur WHERE email = :email');
        $stmt->execute(['email' => $email]);

        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    /**
     * @return array<int, array<string, mixed>>
     */
    public function getAll(): array
    {
        $pdo = Database::getConnection();
        $stmt = $pdo->query(
            'SELECT id_utilisateur, nom, prenom, telephone, email, est_admin
             FROM utilisateur ORDER BY nom ASC, prenom ASC'
        );

        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
}