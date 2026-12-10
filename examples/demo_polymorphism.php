<?php
require_once __DIR__ . '/../vendor/autoload.php';

use App\Entities\Client;
use App\Entities\Ticket;
use App\Entities\Comment;
use App\Contract\NotifiableInterface;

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