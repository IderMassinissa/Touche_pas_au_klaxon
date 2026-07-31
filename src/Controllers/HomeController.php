<?php

namespace App\Controllers;

use App\Models\Trajet;
use App\Core\Session;

class HomeController
{
    public function index(): string
    {
        $trajetModel = new Trajet();
        $trajets = $trajetModel->getTrajetsDisponibles();

        ob_start();
        require __DIR__ . '/../Views/home/index.php';
        return ob_get_clean();
    }
}