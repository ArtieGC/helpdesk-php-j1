<?php
require_once __DIR__ . '/../vendor/autoload.php';

use App\Entities\User;
use App\Entities\Client;
use App\Entities\Technician;

$client = new Client(1, "Alice", "Martin", "alice@example.test");
$technician = new Technician(2, "Karim", "Dupont", "karim@example.test", "Réseau");

// Méthodes héritées de User
echo $client->getDisplayName() . "\n";
echo $technician->getDisplayName() . "\n";

// Comportements spécifiques
echo $client->getRole() . "\n";
echo $technician->getRole() . "\n";
echo $technician->getSpeciality() . "\n";
