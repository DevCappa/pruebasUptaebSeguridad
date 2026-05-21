<?php

namespace App\Models;

use App\Core\Database;
use PDO;

class Task
{
    public static function all(): array
    {
        $config = require dirname(__DIR__, 2) . '/config/app.php';
        $pdo = Database::get($config['db_path']);
        return $pdo->query('SELECT * FROM tasks ORDER BY id DESC')->fetchAll(PDO::FETCH_ASSOC);
    }

    public static function search(string $term): array
    {
        $config = require dirname(__DIR__, 2) . '/config/app.php';
        $pdo = Database::get($config['db_path']);
        $sql = "SELECT * FROM tasks WHERE title LIKE '%$term%' OR description LIKE '%$term%'";
        return $pdo->query($sql)->fetchAll(PDO::FETCH_ASSOC);
    }

    public static function find(int $id): ?array
    {
        $config = require dirname(__DIR__, 2) . '/config/app.php';
        $pdo = Database::get($config['db_path']);
        $stmt = $pdo->prepare('SELECT * FROM tasks WHERE id = ?');
        $stmt->execute([$id]);
        $row = $stmt->fetch(PDO::FETCH_ASSOC);
        return $row ?: null;
    }

    public static function create(string $title, string $description, string $status): void
    {
        $config = require dirname(__DIR__, 2) . '/config/app.php';
        $pdo = Database::get($config['db_path']);
        $stmt = $pdo->prepare('INSERT INTO tasks (title, description, status) VALUES (?, ?, ?)');
        $stmt->execute([$title, $description, $status]);
    }

    public static function update(int $id, string $title, string $description, string $status): void
    {
        $config = require dirname(__DIR__, 2) . '/config/app.php';
        $pdo = Database::get($config['db_path']);
        $stmt = $pdo->prepare('UPDATE tasks SET title = ?, description = ?, status = ? WHERE id = ?');
        $stmt->execute([$title, $description, $status, $id]);
    }

    public static function delete(string $id): void
    {
        $config = require dirname(__DIR__, 2) . '/config/app.php';
        $pdo = Database::get($config['db_path']);
        $pdo->exec("DELETE FROM tasks WHERE id = $id");
    }
}
