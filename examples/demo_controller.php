<?php
require_once __DIR__ . '/../vendor/autoload.php';

use App\Entities\Client;
use App\Repositories\InMemoryTicketRepository;
use App\Services\TicketService;
use App\Controllers\TicketController;

$alice = new Client(1, "Alice", "Martin", "alice@example.test");
$controller = new TicketController(new TicketService(new InMemoryTicketRepository()));

// Créer des tickets depuis le contrôleur (le dernier doit être refusé)
$controller->create("Ordinateur en panne", "Le poste ne démarre plus.", $alice);
$controller->create("Imprimante bloquée", "Bourrage papier.", $alice);
$controller->create("", "Titre vide", $alice);

// Liste des tickets
echo "Nombre de tickets : " . count($controller->index()) . "\n";

// Détail avec un id valide puis inexistant
$controller->show(1)->display();
$controller->show(999);

// Fermer le ticket 1, puis réessayer : le service doit refuser
$controller->close(1);
echo "Statut du ticket 1 : " . $controller->show(1)->getStatus() . "\n";
$controller->close(1);
