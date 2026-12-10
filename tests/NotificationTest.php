<?php
require_once __DIR__ . '/../vendor/autoload.php';
namespace App\tests;

use App\Entities\User;
use App\Entities\Client;
use App\Entities\Technician;
use App\Entities\Comment;
use App\Entities\Ticket;
use App\Contract\NotifiableInterface;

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
