<?php

namespace App\Models;

use App\Core\Database;
use PDO;

class Document
{
    public static function allPublic(): array
    {
        $config = require dirname(__DIR__, 2) . '/config/app.php';
        $pdo = Database::get($config['db_path']);
        return $pdo->query('SELECT id, slug, title FROM documents WHERE is_public = 1')->fetchAll(PDO::FETCH_ASSOC);
    }

    public static function findByUrlId(string $id): ?array
    {
        $config = require dirname(__DIR__, 2) . '/config/app.php';
        $pdo = Database::get($config['db_path']);
        $sql = "SELECT * FROM documents WHERE id = $id LIMIT 1";
        $stmt = $pdo->query($sql);
        $row = $stmt->fetch(PDO::FETCH_ASSOC);
        return $row ?: null;
    }
}
