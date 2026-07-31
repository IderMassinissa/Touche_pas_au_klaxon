<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Touche pas au klaxon</title>
    <link rel="stylesheet" href="/assets/css/app.css">
</head>
<body>
    <?php require __DIR__ . '/../layouts/header.php'; ?>

    <div class="container mt-4">
        <?php if (empty($trajets)): ?>
            <p>Aucun trajet disponible pour le moment.</p>
        <?php else: ?>
            <table class="table table-striped">
                <thead class="table-dark">
                    <tr>
                        <th>Départ</th>
                        <th>Date</th>
                        <th>Destination</th>
                        <th>Date</th>
                        <th>Places</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($trajets as $trajet): ?>
                        <?php
                        $dateDepart = new DateTime($trajet['date_heure_depart']);
                        $dateArrivee = new DateTime($trajet['date_heure_arrivee']);
                        ?>
                        <tr>
                            <td><?= htmlspecialchars($trajet['agence_depart']) ?></td>
                            <td><?= $dateDepart->format('d/m/Y H:i') ?></td>
                            <td><?= htmlspecialchars($trajet['agence_arrivee']) ?></td>
                            <td><?= $dateArrivee->format('d/m/Y H:i') ?></td>
                            <td><?= (int) $trajet['nb_places_disponibles'] ?></td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        <?php endif; ?>
    </div>

    <?php require __DIR__ . '/../layouts/footer.php'; ?>
</body>
</html>