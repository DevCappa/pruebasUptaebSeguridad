<?php

namespace App\Controllers;

use App\Core\Controller;
use App\Models\Task;

class TaskController extends Controller
{
    public function index(): void
    {
        $q = $_GET['q'] ?? '';
        $tasks = $q !== '' ? Task::search($q) : Task::all();
        $sqlPreview = $q !== ''
            ? "SELECT * FROM tasks WHERE title LIKE '%" . $q . "%' OR description LIKE '%" . $q . "%'"
            : null;

        $this->view('task/index', [
            'tasks' => $tasks,
            'q' => $q,
            'sqlPreview' => $sqlPreview,
        ]);
    }

    public function create(): void
    {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            Task::create(
                trim($_POST['title'] ?? ''),
                trim($_POST['description'] ?? ''),
                $_POST['status'] ?? 'pendiente'
            );
            $this->redirect('task/index');
        }
        $this->view('task/form', ['task' => null, 'action' => 'create']);
    }

    public function edit(): void
    {
        $id = (int) ($_GET['id'] ?? 0);
        $task = Task::find($id);
        if (!$task) {
            http_response_code(404);
            echo 'Tarea no encontrada';
            return;
        }

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            Task::update(
                $id,
                trim($_POST['title'] ?? ''),
                trim($_POST['description'] ?? ''),
                $_POST['status'] ?? 'pendiente'
            );
            $this->redirect('task/index');
        }

        $this->view('task/form', ['task' => $task, 'action' => 'edit']);
    }

    public function delete(): void
    {
        $id = $_GET['id'] ?? '';
        if ($id !== '') {
            Task::delete($id);
        }
        $this->redirect('task/index');
    }
}
