<?php
require_once __DIR__ . '/../src/Ticket.php';

$ticket1 = new Ticket(
    "1",
    "Ordinateur ne démarre plus",
    "",
    "",
    ""
);

//echo $ticket1->display();

$ticket2 = new Ticket(
    "2",
    "Impossible d'accéder à la messagerie",
    "",
    "",
    ""
);

$ticket3 = new Ticket(
    "3",
    "Problème d'imprimante",
    "",
    "",
    ""
);

$ticket3->display();
$ticket3->changeTitle("Imprimante hors service");
$ticket3->changePriority("haute");
$ticket3->close();
$ticket3->display();

$ticket1->changeTitle("PC en panne");
echo $ticket1->getTitle() . "\n";
$ticket1->changePriority("critique");
echo $ticket1->getPriority() . "\n";

// $ticket1->changeTitle("   ");
// $ticket1->changePriority("urgente++");
// $ticket1->title = "Test";

?>
