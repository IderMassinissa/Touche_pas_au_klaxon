<?php

namespace App\Controllers;

use App\Core\Session;
use App\Models\User;

class AuthController
{
    public function showLoginForm(): string
    {
        $error = Session::get('login_error');
        Session::remove('login_error');

        ob_start();
        require __DIR__ . '/../Views/auth/login.php';
        return ob_get_clean();
    }

    public function login(): void
    {
        $email = trim($_POST['email'] ?? '');
        $password = $_POST['password'] ?? '';

        $userModel = new User();
        $user = $userModel->findByEmail($email);

        if (!$user || !password_verify($password, $user['mot_de_passe'])) {
            Session::set('login_error', 'Email ou mot de passe incorrect.');
            header('Location: /login');
            exit;
        }

        Session::set('user_id', $user['id_utilisateur']);
        Session::set('user_nom', $user['nom']);
        Session::set('user_prenom', $user['prenom']);
        Session::set('user_telephone', $user['telephone']);
        Session::set('user_email', $user['email']);
        Session::set('is_admin', (bool) $user['est_admin']);

        header('Location: /');
        exit;
    }

    public function logout(): void
    {
        Session::destroy();
        header('Location: /');
        exit;
    }
}