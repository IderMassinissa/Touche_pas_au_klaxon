<?php

namespace App\Middleware;

use App\Core\Session;

class AdminMiddleware
{
    public static function handle(): void
    {
        if (!Session::isAdmin()) {
            header('Location: /');
            exit;
        }
    }
}