<?php

require_once __DIR__ . '/../src/Entity/User.php';
require_once __DIR__ . '/../src/Entity/Client.php';
require_once __DIR__ . '/../src/Entity/Technician.php';
require_once __DIR__ . '/../src/Entity/Comment.php';
require_once __DIR__ . '/../src/Entity/Ticket.php';

$camille = new Client(1, 'Camille', 'Ramos', 'camille@example.test');
$karim = new Technician(2, 'Karim', 'Dupont', 'karim@example.test', 'Réseau');

$ticket = new Ticket(1, 'Ordinateur en panne', 'Il ne démarre plus.', $camille, 'haute');
$ticket->assignTo($karim);

$ticket->addComment(new Comment('Mon écran reste noir.', $camille));
$ticket->addComment(new Comment('Je passe voir ça cet après-midi.', $karim));

$ticket->display();
