<!DOCTYPE html>
<html lang="fr">

<head>
  <meta charset="UTF-8">
  <title>Utilisateurs - Touche pas au klaxon</title>
  <link rel="stylesheet" href="/assets/css/app.css">
</head>

<body>
  <?php require __DIR__ . '/../layouts/header.php'; ?>

  <div class="container mt-4">
    <h2 class="mb-4">Utilisateurs</h2>
    <table class="table table-striped">
      <thead class="table-dark">
        <tr>
          <th>Nom</th>
          <th>Prénom</th>
          <th>Téléphone</th>
          <th>Email</th>
          <th>Admin</th>
        </tr>
      </thead>
      <tbody>
        <?php foreach ($users as $user): ?>
          <tr>
            <td>
              <?= htmlspecialchars($user['nom']) ?>
            </td>
            <td>
              <?= htmlspecialchars($user['prenom']) ?>
            </td>
            <td>
              <?= htmlspecialchars($user['telephone']) ?>
            </td>
            <td>
              <?= htmlspecialchars($user['email']) ?>
            </td>
            <td>
              <?= $user['est_admin'] ? 'Oui' : 'Non' ?>
            </td>
          </tr>
        <?php endforeach; ?>
      </tbody>
    </table>
  </div>

  <?php require __DIR__ . '/../layouts/footer.php'; ?>
</body>

</html>