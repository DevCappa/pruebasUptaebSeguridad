<?php

namespace App\Controllers;

use App\Core\Controller;

class DashboardController extends Controller
{
    public function index(): void
    {
        if (empty($_SESSION['user'])) {
            $this->redirect('auth/login');
        }

        $this->view('dashboard/index', [
            'user' => $_SESSION['user'],
        ]);
    }
}
