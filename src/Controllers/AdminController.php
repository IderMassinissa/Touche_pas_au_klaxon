<?php

namespace App\Controllers;

class AdminController
{
  public function dashboard(): string
  {
    ob_start();
    require __DIR__ . '/../Views/admin/dashboard.php';
    return ob_get_clean();
  }
}