<?php

require_once __DIR__ . "/../src/Entity/User.php";
require_once __DIR__ . "/../src/Entity/Client.php";
require_once __DIR__ . "/../src/Entity/Technician.php";

$client = new Client(1, "Alice", "Martin", "alice@example.test");
$technician = new Technician(2, "Karim", "Dupont", "karim@example.test", "Réseau");

// Méthodes héritées de User
echo $client->getDisplayName() . "\n";
echo $technician->getDisplayName() . "\n";

// Comportements spécifiques
echo $client->getRole() . "\n";
echo $technician->getRole() . "\n";
echo $technician->getSpeciality() . "\n";
