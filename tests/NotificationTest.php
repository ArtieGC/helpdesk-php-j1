<?php

require_once __DIR__ . "/../src/Entity/User.php";
require_once __DIR__ . "/../src/Entity/Client.php";
require_once __DIR__ . "/../src/Entity/Comment.php";
require_once __DIR__ . "/../src/Entity/Ticket.php";

$client = new Client(1, "Alice", "Martin", "alice@example.test");
$ticket = new Ticket(12, "Connexion impossible", "Plus de réseau.", $client);
$comment = new Comment("Je n'ai plus internet.", $client);

assert($ticket instanceof NotifiableInterface);
assert($comment instanceof NotifiableInterface);

assert($ticket->getNotificationMessage() === 'Le ticket #12 "Connexion impossible" est actuellement ouvert.');
assert($comment->getNotificationMessage() === "Nouveau commentaire de Alice Martin : Je n'ai plus internet.");

foreach ([$ticket, $comment] as $item) {
    assert($item->getNotificationMessage() !== "");
}

echo "Tous les tests sont passés.\n";
