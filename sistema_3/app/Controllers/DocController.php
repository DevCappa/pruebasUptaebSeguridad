<?php

namespace App\Controllers;

use App\Core\Controller;
use App\Models\Document;

class DocController extends Controller
{
    public function view(): void
    {
        $id = $_GET['id'] ?? '';
        $doc = Document::findByUrlId($id);
        $sqlPreview = "SELECT * FROM documents WHERE id = " . $id . " LIMIT 1";

        $this->view('doc/view', [
            'doc' => $doc,
            'id' => $id,
            'sqlPreview' => $sqlPreview,
        ]);
    }

    /**
     * VULNERABILIDAD: Path traversal — parámetro file en URL.
     */
    public function file(): void
    {
        $config = require dirname(__DIR__, 2) . '/config/app.php';
        $file = $_GET['file'] ?? 'publico.txt';
        $path = $config['docs_path'] . '/' . $file;
        $content = null;
        $error = null;

        if (is_readable($path)) {
            $content = file_get_contents($path);
        } else {
            $error = 'No se pudo leer el archivo.';
        }

        $this->view('doc/file', [
            'file' => $file,
            'path' => $path,
            'content' => $content,
            'error' => $error,
        ]);
    }
}
