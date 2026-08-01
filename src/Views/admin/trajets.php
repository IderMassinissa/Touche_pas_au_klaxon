<!DOCTYPE html>
<html lang="fr">

<head>
  <meta charset="UTF-8">
  <title>Trajets - Touche pas au klaxon</title>
  <link rel="stylesheet" href="/assets/css/app.css">
</head>

<body>
  <?php require __DIR__ . '/../layouts/header.php'; ?>

  <?php $flashMessage = \App\Core\Flash::get(); ?>
  <?php if ($flashMessage): ?>
    <div class="container mt-3">
      <div class="alert alert-info">
        <?= htmlspecialchars($flashMessage) ?>
      </div>
    </div>
  <?php endif; ?>

  <div class="container mt-4">
    <h2 class="mb-4">Trajets</h2>
    <table class="table table-striped">
      <thead class="table-dark">
        <tr>
          <th>Auteur</th>
          <th>Départ</th>
          <th>Date</th>
          <th>Destination</th>
          <th>Date</th>
          <th>Places</th>
          <th></th>
        </tr>
      </thead>
      <tbody>
        <?php foreach ($trajets as $trajet): ?>
          <?php
          $dateDepart = new DateTime($trajet['date_heure_depart']);
          $dateArrivee = new DateTime($trajet['date_heure_arrivee']);
          ?>
          <tr>
            <td>
              <?= htmlspecialchars($trajet['auteur_prenom'] . ' ' . $trajet['auteur_nom']) ?>
            </td>
            <td>
              <?= htmlspecialchars($trajet['agence_depart']) ?>
            </td>
            <td>
              <?= $dateDepart->format('d/m/Y H:i') ?>
            </td>
            <td>
              <?= htmlspecialchars($trajet['agence_arrivee']) ?>
            </td>
            <td>
              <?= $dateArrivee->format('d/m/Y H:i') ?>
            </td>
            <td>
              <?= (int) $trajet['nb_places_disponibles'] ?> /
              <?= (int) $trajet['nb_places_total'] ?>
            </td>
            <td>
              <form method="POST" action="/admin/trajets/<?= (int) $trajet['id_trajet'] ?>/delete"
                onsubmit="return confirm('Supprimer ce trajet ?');">
                <button type="submit" class="btn btn-sm btn-outline-danger">Supprimer</button>
              </form>
            </td>
          </tr>
        <?php endforeach; ?>
      </tbody>
    </table>
  </div>

  <?php require __DIR__ . '/../layouts/footer.php'; ?>
</body>

</html>