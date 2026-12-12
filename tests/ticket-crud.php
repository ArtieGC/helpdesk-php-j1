<?php

require_once __DIR__ . '/../vendor/autoload.php';

use App\Database\Database;
use App\Repositories\TicketRepository;
use App\Repositories\UserRepository;
use App\Services\TicketService;

$pdo = Database::getConnection();
$tickets = new TicketRepository($pdo);
$users = new UserRepository($pdo);
$service = new TicketService($tickets);

$user = $users->findByEmail('camille@example.test');
assert($user !== null);
$userId = (int) $user['id'];

$id = $tickets->create('Imprimante en panne', 'L\'imprimante du 2e étage ne répond plus.', 'normal', 'open', $userId);
$ticket = $tickets->findById($id);
assert($ticket !== null);
assert($ticket['title'] === 'Imprimante en panne');
assert(count($tickets->findByUserId($userId)) >= 1);

$tickets->update($id, 'Imprimante hors service', $ticket['description'], 'high', $ticket['status']);
$ticket = $tickets->findById($id);
assert($ticket['title'] === 'Imprimante hors service');
assert($ticket['priority'] === 'high');

assert($tickets->delete($id) === true);
assert($tickets->findById($id) === null);
assert($tickets->delete($id) === false);
assert($tickets->findById(999999) === null);

$id = $service->createTicket('Écran noir', 'L\'écran reste noir au démarrage.', 'urgent', $userId);
$ticket = $tickets->findById($id);
assert($ticket['status'] === 'open');
$tickets->delete($id);

try {
    $service->createTicket('   ', 'Description suffisante.', 'normal', $userId);
    assert(false);
} catch (InvalidArgumentException $e) {
    assert($e->getMessage() === 'Le titre est obligatoire.');
}

try {
    $service->createTicket('Souris', 'Cassée', 'normal', $userId);
    assert(false);
} catch (InvalidArgumentException $e) {
    assert($e->getMessage() === 'La description est trop courte.');
}

try {
    $service->createTicket('Clavier', 'Plusieurs touches ne répondent plus.', 'critique', $userId);
    assert(false);
} catch (InvalidArgumentException $e) {
    assert($e->getMessage() === 'Priorité invalide.');
}

echo "Tous les tests sont passés.\n";
