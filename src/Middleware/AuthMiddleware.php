<?php

namespace App\Middleware;

use App\Core\Session;

class AuthMiddleware
{
    public static function handle(): void
    {
        if (!Session::isAuthenticated()) {
            header('Location: /login');
            exit;
        }
    }
}