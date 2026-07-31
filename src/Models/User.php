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
}