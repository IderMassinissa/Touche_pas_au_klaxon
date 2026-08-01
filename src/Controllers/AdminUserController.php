<?php

namespace App\Controllers;

use App\Models\User;

class AdminUserController
{
  public function index(): string
  {
    $userModel = new User();
    $users = $userModel->getAll();

    ob_start();
    require __DIR__ . '/../Views/admin/users.php';
    return ob_get_clean();
  }
}