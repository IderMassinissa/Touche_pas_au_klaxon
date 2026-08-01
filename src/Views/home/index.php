<?php use App\Core\Session; ?>
<!DOCTYPE html>
<html lang="fr">

<head>
  <meta charset="UTF-8">
  <title>Touche pas au klaxon</title>
  <link rel="stylesheet" href="/assets/css/app.css">
</head>

<body>
  <?php require __DIR__ . '/../layouts/header.php'; ?>

  <?php $flashMessage = \App\Core\Flash::get(); ?>
  <?php if ($flashMessage): ?>
    <div class="container mt-3">
      <div class="alert alert-success"><?= htmlspecialchars($flashMessage) ?></div>
    </div>
  <?php endif; ?>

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
            <th></th>
          </tr>
        </thead>
        <tbody>
          <?php foreach ($trajets as $trajet): ?>
            <?php
            $dateDepart = new DateTime($trajet['date_heure_depart']);
            $dateArrivee = new DateTime($trajet['date_heure_arrivee']);
            $estAuteur = ($isAuthenticated ?? false) && (int) $trajet['id_utilisateur'] === (int) Session::get('user_id');
            ?>
            <tr>
              <td><?= htmlspecialchars($trajet['agence_depart']) ?></td>
              <td><?= $dateDepart->format('d/m/Y H:i') ?></td>
              <td><?= htmlspecialchars($trajet['agence_arrivee']) ?></td>
              <td><?= $dateArrivee->format('d/m/Y H:i') ?></td>
              <td><?= (int) $trajet['nb_places_disponibles'] ?></td>
              <td class="text-nowrap">
                <?php if ($isAuthenticated ?? false): ?>
                  <button type="button" class="btn btn-sm btn-outline-secondary"
                    onclick="showDetails(<?= (int) $trajet['id_trajet'] ?>)">
                    Détails
                  </button>
                <?php endif; ?>
                <?php if ($estAuteur): ?>
                  <a href="/trajet/<?= (int) $trajet['id_trajet'] ?>/edit" class="btn btn-sm btn-outline-primary">
                    Modifier
                  </a>
                  <form method="POST" action="/trajet/<?= (int) $trajet['id_trajet'] ?>/delete" class="d-inline"
                    onsubmit="return confirm('Supprimer ce trajet ?');">
                    <button type="submit" class="btn btn-sm btn-outline-danger">Supprimer</button>
                  </form>
                <?php endif; ?>
              </td>
            </tr>
          <?php endforeach; ?>
        </tbody>
      </table>
    <?php endif; ?>
  </div>

  <div class="modal fade" id="detailsModal" tabindex="-1">
    <div class="modal-dialog">
      <div class="modal-content">
        <div class="modal-header">
          <h5 class="modal-title">Détails du trajet</h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
        </div>
        <div class="modal-body">
          <p><strong>Auteur :</strong> <span id="detailAuteur"></span></p>
          <p><strong>Téléphone :</strong> <span id="detailTelephone"></span></p>
          <p><strong>Email :</strong> <span id="detailEmail"></span></p>
          <p><strong>Nombre total de places :</strong> <span id="detailPlaces"></span></p>
        </div>
        <div class="modal-footer">
          <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Fermer</button>
        </div>
      </div>
    </div>
  </div>

  <?php require __DIR__ . '/../layouts/footer.php'; ?>

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
  <script>
    function showDetails(idTrajet) {
      fetch('/trajet/' + idTrajet + '/details')
        .then(response => response.json())
        .then(data => {
          document.getElementById('detailAuteur').textContent = data.prenom + ' ' + data.nom;
          document.getElementById('detailTelephone').textContent = data.telephone;
          document.getElementById('detailEmail').textContent = data.email;
          document.getElementById('detailPlaces').textContent = data.nb_places_total;
          new bootstrap.Modal(document.getElementById('detailsModal')).show();
        });
    }
  </script>
</body>

</html>