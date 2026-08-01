<!DOCTYPE html>
<html lang="fr">

<head>
  <meta charset="UTF-8">
  <title>Agences - Touche pas au klaxon</title>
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
    <h2 class="mb-4">Agences</h2>

    <div class="card mb-4" style="max-width: 400px;">
      <div class="card-body">
        <h6 class="card-subtitle mb-3">Ajouter une agence</h6>
        <form method="POST" action="/admin/agences/create" class="d-flex gap-2">
          <input type="text" class="form-control" name="nom_agence" placeholder="Nom de la ville" required>
          <button type="submit" class="btn btn-primary">Ajouter</button>
        </form>
      </div>
    </div>

    <table class="table table-striped" style="max-width: 500px;">
      <thead class="table-dark">
        <tr>
          <th>Nom</th>
          <th></th>
        </tr>
      </thead>
      <tbody>
        <?php foreach ($agences as $agence): ?>
          <tr>
            <td>
              <form method="POST" action="/admin/agences/<?= (int) $agence['id_agence'] ?>/edit" class="d-flex gap-2">
                <input type="text" class="form-control form-control-sm" name="nom_agence"
                  value="<?= htmlspecialchars($agence['nom_agence']) ?>" required>
                <button type="submit" class="btn btn-sm btn-outline-primary">Modifier</button>
              </form>
            </td>
            <td>
              <form method="POST" action="/admin/agences/<?= (int) $agence['id_agence'] ?>/delete"
                onsubmit="return confirm('Supprimer cette agence ?');">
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