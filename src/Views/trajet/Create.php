<?php use App\Core\Session; ?>
<!DOCTYPE html>
<html lang="fr">

<head>
  <meta charset="UTF-8">
  <title>Créer un trajet - Touche pas au klaxon</title>
  <link rel="stylesheet" href="/assets/css/app.css">
</head>

<body>
  <?php require __DIR__ . '/../layouts/header.php'; ?>

  <div class="container mt-4" style="max-width: 600px;">
    <h2 class="mb-4">Proposer un trajet</h2>

    <?php if (!empty($error)): ?>
      <div class="alert alert-danger"><?= htmlspecialchars($error) ?></div>
    <?php endif; ?>

    <div class="card mb-4">
      <div class="card-body">
        <h6 class="card-subtitle mb-2 text-muted">Vos informations</h6>
        <p class="mb-1"><?= htmlspecialchars($prenom . ' ' . $nom) ?></p>
        <p class="mb-1"><?= htmlspecialchars(Session::get('user_telephone')) ?></p>
        <p class="mb-0"><?= htmlspecialchars(Session::get('user_email')) ?></p>
      </div>
    </div>

    <form method="POST" action="/trajet/create">
      <div class="row mb-3">
        <div class="col">
          <label for="id_agence_depart" class="form-label">Agence de départ</label>
          <select class="form-select" id="id_agence_depart" name="id_agence_depart" required>
            <option value="">Choisir...</option>
            <?php foreach ($agences as $agence): ?>
              <option value="<?= (int) $agence['id_agence'] ?>">
                <?= htmlspecialchars($agence['nom_agence']) ?>
              </option>
            <?php endforeach; ?>
          </select>
        </div>
        <div class="col">
          <label for="date_heure_depart" class="form-label">Date/heure de départ</label>
          <input type="datetime-local" class="form-control" id="date_heure_depart" name="date_heure_depart" required>
        </div>
      </div>

      <div class="row mb-3">
        <div class="col">
          <label for="id_agence_arrivee" class="form-label">Agence d'arrivée</label>
          <select class="form-select" id="id_agence_arrivee" name="id_agence_arrivee" required>
            <option value="">Choisir...</option>
            <?php foreach ($agences as $agence): ?>
              <option value="<?= (int) $agence['id_agence'] ?>">
                <?= htmlspecialchars($agence['nom_agence']) ?>
              </option>
            <?php endforeach; ?>
          </select>
        </div>
        <div class="col">
          <label for="date_heure_arrivee" class="form-label">Date/heure d'arrivée</label>
          <input type="datetime-local" class="form-control" id="date_heure_arrivee" name="date_heure_arrivee" required>
        </div>
      </div>

      <div class="mb-3">
        <label for="nb_places_total" class="form-label">Nombre de places</label>
        <input type="number" class="form-control" id="nb_places_total" name="nb_places_total" min="1" max="8" required
          style="max-width: 150px;">
      </div>

      <button type="submit" class="btn btn-primary">Proposer ce trajet</button>
    </form>
  </div>

  <?php require __DIR__ . '/../layouts/footer.php'; ?>
</body>

</html>