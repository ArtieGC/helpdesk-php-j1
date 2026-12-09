<?php

require_once __DIR__ . "/../src/Entity/User.php";
require_once __DIR__ . "/../src/Entity/Client.php";
require_once __DIR__ . "/../src/Entity/Comment.php";
require_once __DIR__ . "/../src/Entity/Ticket.php";

function displayNotification(NotifiableInterface $item): void
{
    echo $item->getNotificationMessage() . "\n";
}

$client = new Client(1, "Alice", "Martin", "alice@example.test");
$ticket = new Ticket(12, "Connexion impossible", "Plus de réseau.", $client);
$comment = new Comment("Je n'ai plus internet.", $client);

displayNotification($ticket);
displayNotification($comment);

$items = [$ticket, $comment];

foreach ($items as $item) {
    displayNotification($item);
}
