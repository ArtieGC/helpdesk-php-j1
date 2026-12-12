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

$camille = $users->findByEmail('camille@example.test');
$alice = $users->findByEmail('alice@example.test');
$thomas = $users->findByEmail('thomas@example.test');

$title = "L'écran ne s'allume plus";
$id = $service->createTicket($title, 'Titre contenant des apostrophes.', 'normal', (int) $camille['id']);
$ticket = $tickets->findById($id);
assert($ticket['title'] === $title);
$tickets->delete($id);

$injection = "x' OR '1'='1";
$id = $service->createTicket($injection, 'Tentative d\'injection SQL.', 'normal', (int) $camille['id']);
$ticket = $tickets->findById($id);
assert($ticket['title'] === $injection);
assert($users->findByEmail($injection) === null);
$tickets->delete($id);

$html = '<script>alert(1)</script>';
assert(htmlspecialchars($html, ENT_QUOTES, 'UTF-8') === '&lt;script&gt;alert(1)&lt;/script&gt;');

$id = $service->createTicket('Ticket de Camille', 'Ticket réservé à Camille.', 'normal', (int) $camille['id']);

try {
    $service->getTicket($id, $alice);
    assert(false);
} catch (RuntimeException $e) {
    assert($e->getMessage() === 'Accès refusé à ce ticket.');
}

$ticket = $service->getTicket($id, $thomas);
assert((int) $ticket['id'] === $id);

try {
    $service->changeStatus($id, 'closed', $camille);
    assert(false);
} catch (RuntimeException $e) {
    assert($e->getMessage() === 'Seuls les techniciens et les administrateurs peuvent modifier le statut.');
}

assert($service->changeStatus($id, 'closed', $thomas) === true);
$ticket = $tickets->findById($id);
assert($ticket['status'] === 'closed');
$tickets->delete($id);

echo "Tous les tests sont passés.\n";
