<?php
 
require_once __DIR__ . "/../src/Entity/User.php";
require_once __DIR__ . "/../src/Entity/Client.php";
require_once __DIR__ . "/../src/Entity/Technician.php";
 
$client = new Client(1, "Alice", "Martin", "alice@example.test");
$technician = new Technician(2, "Karim", "Dupont", "karim@example.test", "Réseau");

$error = false;
try {
    new User(3, "Test", "Test", "test@example.test"); //erreur volontaire 
} catch (Error $e) {
    $error = true;
}
assert($error === true);
 
assert($client->getFullName() === "Alice Martin");
assert($client->getEmail() === "alice@example.test");
assert($technician->getFullName() === "Karim Dupont");
assert($technician->getEmail() === "karim@example.test");
 
assert($client->getRole() === "Client");
assert($technician->getRole() === "Technicien");
assert($technician->getSpeciality() === "Réseau");
 
assert($client instanceof User);
assert($technician instanceof User);
 
echo "Tous les tests sont passés.\n";
