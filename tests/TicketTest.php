<?php

require_once __DIR__ . "/../src/Entity/User.php";
require_once __DIR__ . "/../src/Entity/Client.php";
require_once __DIR__ . "/../src/Entity/Technician.php";
require_once __DIR__ . "/../src/Entity/Comment.php";
require_once __DIR__ . "/../src/Entity/Ticket.php";

$client = new Client(1, "Alice", "Martin", "alice@example.test");
$technician = new Technician(2, "Karim", "Dupont", "karim@example.test", "Réseau");
$ticket = new Ticket(1, "Ordinateur en panne", "Il ne démarre plus.", $client);

assert($ticket->getCreator() === $client);
assert($ticket->getAssignedTechnician() === null);

$ticket->assignTo($technician);
assert($ticket->getAssignedTechnician() === $technician);

$comment1 = new Comment("Premier message", $client);
$comment2 = new Comment("Second message", $technician);
$ticket->addComment($comment1);
$ticket->addComment($comment2);

assert(count($ticket->getComments()) === 2);
assert($ticket->getComments() === [$comment1, $comment2]);

echo "Tous les tests sont passés.\n";
