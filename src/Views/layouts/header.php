<?php

use App\Core\Session;

$appName = 'Touche pas au klaxon';
$isAuthenticated = Session::isAuthenticated();
$isAdmin = Session::isAdmin();
$prenom = Session::get('user_prenom');
$nom = Session::get('user_nom');
?>
<nav class="navbar navbar-expand-lg" style="background-color: var(--bs-light); border-radius: 0 0 1rem 1rem;">
  <div class="container-fluid px-4 py-2">
    <a class="navbar-brand fw-bold" href="/" style="color: var(--bs-secondary);"><?= htmlspecialchars($appName) ?></a>

    <?php if (!$isAuthenticated): ?>
      <!-- Visiteur non connecté -->
      <div>
        <a href="/login" class="btn btn-dark">Connexion</a>
      </div>

    <?php elseif ($isAdmin): ?>
      <!-- Administrateur -->
      <div class="d-flex align-items-center gap-3">
        <a href="/admin/utilisateurs" class="btn btn-secondary">Utilisateurs</a>
        <a href="/admin/agences" class="btn btn-secondary">Agences</a>
        <a href="/admin/trajets" class="btn btn-secondary">Trajets</a>
        <span>Bonjour <?= htmlspecialchars($prenom) ?> <?= htmlspecialchars($nom) ?></span>
        <a href="/logout" class="btn btn-dark">Déconnexion</a>
      </div>

    <?php else: ?>
      <!-- Utilisateur connecté -->
      <div class="d-flex align-items-center gap-3">
        <a href="/trajet/create" class="btn btn-dark">Créer un trajet</a>
        <span>Bonjour <?= htmlspecialchars($prenom) ?> <?= htmlspecialchars($nom) ?></span>
        <a href="/logout" class="btn btn-dark">Déconnexion</a>
      </div>
    <?php endif; ?>
  </div>
</nav>