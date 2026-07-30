<?php

require_once __DIR__ . '/../vendor/autoload.php';

use App\Config\Database;
use Dotenv\Dotenv;

$dotenv = Dotenv::createImmutable(__DIR__ . '/..');
$dotenv->load();

$pdo = Database::getConnection();

echo "Vidage des tables existantes...\n";
$pdo->exec('SET FOREIGN_KEY_CHECKS = 0');
$pdo->exec('TRUNCATE TABLE trajet');
$pdo->exec('TRUNCATE TABLE utilisateur');
$pdo->exec('TRUNCATE TABLE agence');
$pdo->exec('SET FOREIGN_KEY_CHECKS = 1');

// --- Agences ---
echo "Insertion des agences...\n";
$agencesFile = __DIR__ . '/../docs/jeu-d-essais/agences.txt';
$agences = array_filter(array_map('trim', file($agencesFile)));

$stmtAgence = $pdo->prepare('INSERT INTO agence (nom_agence) VALUES (:nom)');
$agenceIds = [];
foreach ($agences as $nomAgence) {
    $stmtAgence->execute(['nom' => $nomAgence]);
    $agenceIds[] = (int) $pdo->lastInsertId();
}

// --- Utilisateurs ---
echo "Insertion des utilisateurs...\n";
$usersFile = __DIR__ . '/../docs/jeu-d-essais/users.txt';
$lines = array_filter(array_map('trim', file($usersFile)));

$defaultPassword = password_hash('password123', PASSWORD_BCRYPT);

$stmtUser = $pdo->prepare(
    'INSERT INTO utilisateur (nom, prenom, telephone, email, mot_de_passe, est_admin)
     VALUES (:nom, :prenom, :telephone, :email, :mdp, :admin)'
);

$userIds = [];
foreach ($lines as $line) {
    [$nom, $prenom, $telephone, $email] = explode(',', $line);
    $stmtUser->execute([
        'nom' => $nom,
        'prenom' => $prenom,
        'telephone' => $telephone,
        'email' => $email,
        'mdp' => $defaultPassword,
        'admin' => 0,
    ]);
    $userIds[] = (int) $pdo->lastInsertId();
}

// --- Compte admin ---
echo "Insertion du compte admin...\n";
$stmtUser->execute([
    'nom' => 'Admin',
    'prenom' => 'Compte',
    'telephone' => '0600000000',
    'email' => 'admin@touchepasauklaxon.fr',
    'mdp' => $defaultPassword,
    'admin' => 1,
]);
$adminId = (int) $pdo->lastInsertId();

// --- Trajets de test ---
echo "Insertion des trajets...\n";
$stmtTrajet = $pdo->prepare(
    'INSERT INTO trajet
     (date_heure_depart, date_heure_arrivee, nb_places_total, nb_places_disponibles,
      id_utilisateur, id_agence_depart, id_agence_arrivee)
     VALUES (:depart, :arrivee, :total, :dispo, :user, :agence_depart, :agence_arrivee)'
);

$trajets = [
    // Trajets futurs avec places disponibles (doivent apparaître sur l'accueil)
    ['+2 days', '+2 days +3 hours', 4, 2, $userIds[0], $agenceIds[0], $agenceIds[1]],
    ['+3 days', '+3 days +5 hours', 3, 1, $userIds[1], $agenceIds[2], $agenceIds[3]],
    ['+5 days', '+5 days +2 hours', 2, 2, $userIds[0], $agenceIds[1], $agenceIds[4]],
    // Trajet futur SANS place disponible (ne doit PAS apparaître sur l'accueil)
    ['+4 days', '+4 days +4 hours', 3, 0, $userIds[2], $agenceIds[3], $agenceIds[5]],
    // Trajet passé (ne doit PAS apparaître sur l'accueil)
    ['-2 days', '-2 days +3 hours', 4, 4, $userIds[1], $agenceIds[0], $agenceIds[2]],
];

foreach ($trajets as [$depart, $arrivee, $total, $dispo, $userId, $agDep, $agArr]) {
    $stmtTrajet->execute([
        'depart' => date('Y-m-d H:i:s', strtotime($depart)),
        'arrivee' => date('Y-m-d H:i:s', strtotime($arrivee)),
        'total' => $total,
        'dispo' => $dispo,
        'user' => $userId,
        'agence_depart' => $agDep,
        'agence_arrivee' => $agArr,
    ]);
}

echo "\nTerminé.\n";
echo "Compte admin : admin@touchepasauklaxon.fr / password123\n";
echo "Compte utilisateur (exemple) : {$lines[0]} / password123\n";