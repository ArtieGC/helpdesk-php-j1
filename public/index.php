<?php
namespace App\public;
require_once __DIR__ . '/../vendor/autoload.php';

use App\Entities\Ticket;
use App\Entities\Client;
use App\Entities\User;
use App\Entities\Comment;

$camille = new Client(1, "Camille", "Martin", "camille@example.test");
 
$ticket1 = new Ticket(1, "Ordinateur ne démarre plus", "L'écran reste noir.", $camille, "haute", "ouvert");
$ticket2 = new Ticket(2, "Problème de connexion Wi-Fi", "Le réseau se coupe.", $camille, "normale", "ouvert");
$ticket3 = new Ticket(3, "Accès à la messagerie impossible", "Mot de passe refusé.", $camille, "critique", "ouvert");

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