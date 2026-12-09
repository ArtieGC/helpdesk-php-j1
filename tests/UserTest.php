<?php

require_once __DIR__ . "/../src/Entity/User.php";
require_once __DIR__ . "/../src/Entity/Client.php";
require_once __DIR__ . "/../src/Entity/Technician.php";

$client = new Client(1, "Alice", "Martin", "alice@example.test");
$technician = new Technician(2, "Karim", "Dupont", "karim@example.test", "Réseau");

// User est abstraite : PHP doit refuser de l'instancier
try {
    new User(3, "Test", "Test", "test@example.test");
    assert(false);
} catch (Error $e) {
}

assert($client->getEmail() === "alice@example.test");
assert($technician->getEmail() === "karim@example.test");
assert($client->getRole() === "Client");
assert($technician->getRole() === "Technicien");
assert($technician->getSpeciality() === "Réseau");
assert($client instanceof User);
assert($technician instanceof User);

echo "Tous les tests sont passés.\n";
