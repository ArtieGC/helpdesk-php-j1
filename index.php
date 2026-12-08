<?php
 
require_once __DIR__ . '/src/Ticket.php';
 
$ticket1 = new Ticket(1, "Ordinateur ne démarre plus", "L'écran reste noir.", "haute", "ouvert");
$ticket2 = new Ticket(2, "Problème de connexion Wi-Fi", "Le réseau se coupe.", "normale", "ouvert");
$ticket3 = new Ticket(3, "Accès à la messagerie impossible", "Mot de passe refusé.", "critique", "ouvert");

echo "--- Etat initial ---\n";
$ticket1->display();
$ticket2->display();
$ticket3->display();
 
$ticket1->changePriority("critique");
$ticket2->changeTitle("Wi-Fi hors service");
$ticket3->close("ferme");
 

echo "--- Etat final ---\n";
$ticket1->display();
$ticket2->display();
$ticket3->display(); 
?>