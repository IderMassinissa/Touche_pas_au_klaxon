<?php use App\Core\Session; ?>
<!DOCTYPE html>
<html lang="fr">

<head>
  <meta charset="UTF-8">
  <title>Modifier le trajet - Touche pas au klaxon</title>
  <link rel="stylesheet" href="/assets/css/app.css">
</head>

<body>
  <?php require __DIR__ . '/../layouts/header.php'; ?>

  <div class="container mt-4" style="max-width: 600px;">
    <h2 class="mb-4">Modifier le trajet</h2>

    <?php if (!empty($error)): ?>
      <div class="alert alert-danger">
        <?= htmlspecialchars($error) ?>
      </div>
    <?php endif; ?>

    <form method="POST" action="/trajet/<?= (int) $trajet['id_trajet'] ?>/edit">
      <div class="row mb-3">
        <div class="col">
          <label for="id_agence_depart" class="form-label">Agence de départ</label>
          <select class="form-select" id="id_agence_depart" name="id_agence_depart" required>
            <?php foreach ($agences as $agence): ?>
              <option value="<?= (int) $agence['id_agence'] ?>" <?= (int) $agence['id_agence'] === (int) $trajet['id_agence_depart'] ? 'selected' : '' ?>>
                <?= htmlspecialchars($agence['nom_agence']) ?>
              </option>
            <?php endforeach; ?>
          </select>
        </div>
        <div class="col">
          <label for="date_heure_depart" class="form-label">Date/heure de départ</label>
          <input type="datetime-local" class="form-control" id="date_heure_depart" name="date_heure_depart"
            value="<?= (new DateTime($trajet['date_heure_depart']))->format('Y-m-d\TH:i') ?>" required>
        </div>
      </div>

      <div class="row mb-3">
        <div class="col">
          <label for="id_agence_arrivee" class="form-label">Agence d'arrivée</label>
          <select class="form-select" id="id_agence_arrivee" name="id_agence_arrivee" required>
            <?php foreach ($agences as $agence): ?>
              <option value="<?= (int) $agence['id_agence'] ?>" <?= (int) $agence['id_agence'] === (int) $trajet['id_agence_arrivee'] ? 'selected' : '' ?>>
                <?= htmlspecialchars($agence['nom_agence']) ?>
              </option>
            <?php endforeach; ?>
          </select>
        </div>
        <div class="col">
          <label for="date_heure_arrivee" class="form-label">Date/heure d'arrivée</label>
          <input type="datetime-local" class="form-control" id="date_heure_arrivee" name="date_heure_arrivee"
            value="<?= (new DateTime($trajet['date_heure_arrivee']))->format('Y-m-d\TH:i') ?>" required>
        </div>
      </div>

      <div class="mb-3">
        <label for="nb_places_total" class="form-label">Nombre de places</label>
        <input type="number" class="form-control" id="nb_places_total" name="nb_places_total"
          value="<?= (int) $trajet['nb_places_total'] ?>" min="1" max="8" required style="max-width: 150px;">
      </div>

      <button type="submit" class="btn btn-primary">Enregistrer les modifications</button>
    </form>
  </div>

  <?php require __DIR__ . '/../layouts/footer.php'; ?>
</body>

</html>