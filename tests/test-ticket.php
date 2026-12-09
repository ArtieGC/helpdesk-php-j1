<?php
require_once __DIR__ . '/../src/Entity/User.php';
require_once __DIR__ . '/../src/Entity/Client.php';
require_once __DIR__ . '/../src/Entity/Comment.php';
require_once __DIR__ . '/../src/Entity/Ticket.php';

$camille = new Client(1, "Camille", "Martin", "camille@example.test");
 
$ticket1 = new Ticket(
    1,
    "Ordinateur ne démarre plus",
    "L'écran reste noir.",
    $camille,
    "haute",
    "ouvert"
);
 
echo $ticket1->getTitle() . "\n";
 
$ticket2 = new Ticket(
    2,
    "Impossible d'accéder à la messagerie",
    "Mot de passe refusé.",
    $camille,
    "normale",
    "ouvert"
);
 
echo $ticket2->getTitle() . "\n";
 
$ticket3 = new Ticket(
    3,
    "Problème imprimante",
    "Elle n'imprime plus.",
    $camille,
    "normale",
    "ouvert"
);
 
// Scénario de l'activité 3, jour1
$ticket3->display();
$ticket3->changeTitle("Imprimante hors service");
$ticket3->changePriority("haute");
$ticket3->close();
$ticket3->display();
 
// Tests de l'activité 4, jour 1
$ticket1->changeTitle("PC en panne");
echo $ticket1->getTitle() . "\n";
$ticket1->changePriority("critique");
echo $ticket1->getPriority() . "\n";
 
// Tests d'erreur : enlever les // d'UNE seule ligne à la fois
// $ticket1->changeTitle("   ");
// $ticket1->changePriority("urgente++");
// $ticket1->title = "Test";
?>
 
 