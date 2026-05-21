<?php

namespace App\Models;

use App\Core\Database;
use PDO;

class User
{
    public static function findByCredentials(string $username, string $password): ?array
    {
        $config = require dirname(__DIR__, 2) . '/config/app.php';
        $pdo = Database::get($config['db_path']);

        $sql = "SELECT * FROM users WHERE username = '$username' AND password = '$password' LIMIT 1";
        $stmt = $pdo->query($sql);
        $row = $stmt->fetch(PDO::FETCH_ASSOC);

        return $row ?: null;
    }
}
