<?php

namespace App\Controllers;

use App\Core\Controller;

class HomeController extends Controller
{
    public function index(): void
    {
        if (!empty($_SESSION['user'])) {
            $this->redirect('dashboard/index');
        }
        $this->view('home/index', ['title' => 'Portal Académico']);
    }
}
