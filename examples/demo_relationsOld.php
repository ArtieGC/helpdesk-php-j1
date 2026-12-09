<?php

require_once __DIR__ . '/../src/Entity/UserOld.php';
require_once __DIR__ . '/../src/Entity/Comment.php';
require_once __DIR__ . '/../src/Entity/Ticket.php';
 
$camille = new User1(1, 'Camille', 'Ramos', 'alice@example.test');
$camos = new User1(2, 'Camos', 'Ramille', 'karim@example.test');
 
$ticket = new Ticket(1, 'Ordinateur en panne', 'Il ne démarre plus.', $camille, 'haute');
$ticket->assignTo($camos);
 
$ticket->addComment(new Comment('Mon écran reste noir.', $camille));
$ticket->addComment(new Comment('Je passe voir ça cet après-midi.', $camos));
 
$ticket->display();
?>