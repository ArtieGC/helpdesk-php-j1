<?php
require_once __DIR__ . '/../vendor/autoload.php';

use App\Entities\Client;
use App\Entities\Ticket;
use App\Repositories\InMemoryTicketRepository;

$camille = new Client(1, "Camille", "Martin", "camille@example.test");
$repository = new InMemoryTicketRepository();

// 1. Enregistrer un premier ticket
$repository->save(new Ticket(1, "Ordinateur ne démarre plus", "L'écran reste noir.", $camille, "haute", "ouvert"));

// 2. Vérifier qu'il est présent
echo "Ticket 1 : " . $repository->findById(1)->getTitle() . "\n";

// 3. Enregistrer deux autres tickets
$repository->save(new Ticket(2, "Problème de connexion réseau", "Le réseau se coupe.", $camille, "normale", "ouvert"));
$repository->save(new Ticket(3, "Installation d'un logiciel", "Besoin de VS Code.", $camille, "normale", "en_cours"));

// 4. findAll() doit retourner 3 tickets
echo "Nombre de tickets : " . count($repository->findAll()) . "\n";
echo "Ticket 2 : " . $repository->findById(2)->getTitle() . "\n";

// 5. Identifiant inexistant -> NULL
var_dump($repository->findById(999));

// 6. Supprimer un ticket existant -> true
var_dump($repository->delete(2));

// 7. Le ticket 2 n'apparaît plus dans la liste
foreach ($repository->findAll() as $ticket) {
    echo $ticket->getId() . " | " . $ticket->getTitle() . " | " . $ticket->getStatus() . "\n";
}

// 8. Supprimer un identifiant inexistant -> false
var_dump($repository->delete(999));
