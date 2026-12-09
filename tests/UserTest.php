<?php

require_once __DIR__ . "/../src/Entity/User.php";
require_once __DIR__ . "/../src/Entity/Client.php";
require_once __DIR__ . "/../src/Entity/Technician.php";
require_once __DIR__ . "/../src/Entity/Comment.php";
require_once __DIR__ . "/../src/Entity/Ticket.php";

$user = new Client(1, "Alice", "Martin", "alice@example.test");
$technician = new Technician(2, "Karim", "Dupont", "karim@example.test", "Réseau");
$ticket = new Ticket(1, "Ordinateur en panne", "Il ne démarre plus.", $user);

assert($ticket->getCreator() === $user);

assert($ticket->getAssignedTechnician() === null);

$ticket->assignTo($technician);
assert($ticket->getAssignedTechnician() === $technician);

$comment1 = new Comment("Mon écran reste noir.", $user);
$comment2 = new Comment("Je passe voir ça.", $technician);
$ticket->addComment($comment1);
$ticket->addComment($comment2);

assert(count($ticket->getComments()) === 2);
assert($ticket->getComments()[0] === $comment1);
assert($ticket->getComments()[1] === $comment2);

echo "Tous les tests sont passés.\n";
