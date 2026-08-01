<!DOCTYPE html>
<html lang="fr">

<head>
  <meta charset="UTF-8">
  <title>Tableau de bord admin - Touche pas au klaxon</title>
  <link rel="stylesheet" href="/assets/css/app.css">
</head>

<body>
  <?php require __DIR__ . '/../layouts/header.php'; ?>

  <div class="container mt-4">
    <h2 class="mb-4">Tableau de bord administrateur</h2>
    <div class="row g-3">
      <div class="col-md-4">
        <a href="/admin/utilisateurs" class="btn btn-outline-secondary w-100 py-4">Utilisateurs</a>
      </div>
      <div class="col-md-4">
        <a href="/admin/agences" class="btn btn-outline-secondary w-100 py-4">Agences</a>
      </div>
      <div class="col-md-4">
        <a href="/admin/trajets" class="btn btn-outline-secondary w-100 py-4">Trajets</a>
      </div>
    </div>
  </div>

  <?php require __DIR__ . '/../layouts/footer.php'; ?>
</body>

</html>