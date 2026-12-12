<?php

require_once __DIR__ . '/../vendor/autoload.php';

use App\Database\Database;

$pdo = Database::getConnection();

$users = [
    ['Camille', 'Martin', 'camille@example.test', 'user'],
    ['Alice', 'Durand', 'alice@example.test', 'user'],
    ['Thomas', 'Bernard', 'thomas@example.test', 'technician']
];

$statement = $pdo->prepare(
    'INSERT INTO users (firstname, lastname, email, password, role)
    VALUES (:firstname, :lastname, :email, :password, :role)'
);

foreach ($users as $user) {
    $statement->execute([
        'firstname' => $user[0],
        'lastname' => $user[1],
        'email' => $user[2],
        'password' => password_hash('MotDePasseTest123!', PASSWORD_DEFAULT),
        'role' => $user[3]
    ]);
}

echo "Utilisateurs de test créés.\n";
