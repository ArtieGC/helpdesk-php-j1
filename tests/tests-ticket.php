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
echo $ticket3->display();
echo " ---------- ";
$ticket3->changeTitle();
$ticket3->changePriority();
$ticket3->close();
echo $ticket3->display();

?>
