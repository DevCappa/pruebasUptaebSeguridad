<?php

namespace App\Controllers;

use App\Core\Controller;
use App\Models\Document;

class HomeController extends Controller
{
    public function index(): void
    {
        $this->view('home/index', [
            'documents' => Document::allPublic(),
        ]);
    }
    public function go(): void
    {
        $target = $_GET['url'] ?? 'index.php?route=home/index';
        header('Location: ' . $target);
        exit;
    }
}
