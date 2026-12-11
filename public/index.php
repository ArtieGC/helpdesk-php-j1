<?php
require_once __DIR__ . '/../vendor/autoload.php';

use App\Entities\Client;
use App\Repositories\InMemoryTicketRepository;
use App\Services\TicketService;
use App\Controllers\TicketController;

function displayTickets(array $tickets): void
{
    foreach ($tickets as $ticket) {
        echo $ticket->getId() . " | " . $ticket->getTitle() . " | " . $ticket->getStatus() . "\n";
    }
}

// Assemblage des couches : repository -> service -> contrôleur
$repository = new InMemoryTicketRepository();
$service = new TicketService($repository);
$controller = new TicketController($service);

// 1. Utilisateur demandeur
$camille = new Client(1, "Camille", "Martin", "camille@example.test");

// 2-3. Création des deux tickets
$ticket1 = $controller->create("Écran noir au démarrage", "L'écran reste noir après l'allumage.", $camille);
$ticket2 = $controller->create("Problème de messagerie", "Impossible d'envoyer des mails.", $camille);

// 4. Liste des tickets
echo "--- Liste des tickets ---\n";
displayTickets($controller->index());

// 5. Consultation du premier ticket
echo "--- Détail du ticket " . $ticket1->getId() . " ---\n";
$controller->show($ticket1->getId())->display();

// 6. Fermeture du premier ticket
$controller->close($ticket1->getId());

// 7-8. Nouvelle liste : le premier ticket est fermé
echo "--- Liste après fermeture ---\n";
displayTickets($controller->index());

// 9-10. Seconde fermeture : le service refuse
echo "--- Seconde fermeture du ticket " . $ticket1->getId() . " ---\n";
$controller->close($ticket1->getId());
