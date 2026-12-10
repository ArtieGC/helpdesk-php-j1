<?php
use App\Entity\Client;
use App\Entity\User;
use App\Entity\Technician;
use App\Entity\Comment;
use App\Entity\Ticket;

$camille = new Client(1, 'Camille', 'Ramos', 'camille@example.test');
$karim = new Technician(2, 'Karim', 'Dupont', 'karim@example.test', 'Réseau');

$ticket = new Ticket(1, 'Ordinateur en panne', 'Il ne démarre plus.', $camille, 'haute');
$ticket->assignTo($karim);

$ticket->addComment(new Comment('Mon écran reste noir.', $camille));
$ticket->addComment(new Comment('Je passe voir ça cet après-midi.', $karim));

$ticket->display();
