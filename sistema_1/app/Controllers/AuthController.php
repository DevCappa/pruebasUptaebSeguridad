<?php

namespace App\Controllers;

use App\Core\Controller;
use App\Models\User;

class AuthController extends Controller
{
    public function login(): void
    {
        $error = null;
        $attempts = $_SESSION['login_attempts'] ?? 0;
        $lockedUntil = $_SESSION['locked_until'] ?? 0;

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            if (time() < $lockedUntil) {
                $error = 'Demasiados intentos. Espere ' . ($lockedUntil - time()) . ' segundos.';
            } else {
                $username = $_POST['username'] ?? '';
                $password = $_POST['password'] ?? '';

                $user = User::findByCredentials($username, $password);

                if ($user) {
                    $_SESSION['user'] = $user;
                    $_SESSION['login_attempts'] = 0;
                    unset($_SESSION['locked_until']);
                    $this->redirect('dashboard/index');
                }

                $attempts++;
                $_SESSION['login_attempts'] = $attempts;

                $config = require dirname(__DIR__, 2) . '/config/app.php';
                if ($attempts >= $config['max_login_attempts']) {
                    $_SESSION['locked_until'] = time() + $config['lockout_seconds'];
                    $attempts = 0;
                    $_SESSION['login_attempts'] = 0;
                }

                $error = 'Credenciales incorrectas.';
            }
        }

        $this->view('auth/login', [
            'error' => $error,
            'attempts' => $_SESSION['login_attempts'] ?? 0,
        ]);
    }

    public function logout(): void
    {
        session_destroy();
        $this->redirect('auth/login');
    }
}
