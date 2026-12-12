<?php

require_once __DIR__ . '/../vendor/autoload.php';

use App\Database\Database;

try {
    $pdo = Database::getConnection();
} catch (RuntimeException $e) {
    exit($e->getMessage() . "\n");
}

echo "Connexion MySQL réussie\n";

if ($pdo === Database::getConnection()) {
    echo "La même connexion est réutilisée\n";
}
