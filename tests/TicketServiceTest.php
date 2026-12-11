<?php
require_once __DIR__ . '/../vendor/autoload.php';

use App\Entities\Client;
use App\Repositories\InMemoryTicketRepository;
use App\Services\TicketService;

$client = new Client(1, "Alice", "Martin", "alice@example.test");
$service = new TicketService(new InMemoryTicketRepository());

// 1-2. Ticket valide : il est créé ouvert et enregistré
$ticket = $service->createTicket("Ordinateur en panne", "Le poste ne démarre plus.", $client);
assert($ticket->getStatus() === "ouvert");
assert($service->getTicket($ticket->getId()) === $ticket);
assert(count($service->getAllTickets()) === 1);

// 3-4. Titre vide : le service refuse
try {
    $service->createTicket("   ", "Description", $client);
    assert(false);
} catch (InvalidArgumentException $e) {
}

// 5-6. Fermeture d'un ticket ouvert
$service->closeTicket($ticket->getId());
assert($ticket->getStatus() === "ferme");

// 7-8. Seconde fermeture : le service refuse
try {
    $service->closeTicket($ticket->getId());
    assert(false);
} catch (RuntimeException $e) {
}

// 9-10. Ticket inexistant : erreur explicite
try {
    $service->getTicket(999);
    assert(false);
} catch (RuntimeException $e) {
    assert($e->getMessage() === "Ticket introuvable : identifiant 999.");
}

echo "Tous les tests sont passés.\n";
