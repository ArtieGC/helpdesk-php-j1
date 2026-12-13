<?php

require_once __DIR__ . '/../vendor/autoload.php';

use App\Database\Database;
use App\Repositories\TicketRepository;
use App\Repositories\UserRepository;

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

$userRepository = new UserRepository($pdo);
$ticketRepository = new TicketRepository($pdo);

$camille = $userRepository->findByEmail('camille@example.test');
$alice = $userRepository->findByEmail('alice@example.test');

$tickets = [
    ['Imprimante en panne', 'L\'imprimante du 2e étage ne répond plus.', 'high', 'open', $camille['id']],
    ['Accès VPN impossible', 'Le VPN refuse la connexion depuis ce matin.', 'urgent', 'in_progress', $alice['id']],
    ['Installation d\'un logiciel', 'Installer le logiciel de comptabilité sur mon poste.', 'low', 'waiting', $camille['id']]
];

foreach ($tickets as $ticket) {
    $ticketRepository->create($ticket[0], $ticket[1], $ticket[2], $ticket[3], (int) $ticket[4]);
}

echo "Utilisateurs et tickets de démonstration créés.\n";
