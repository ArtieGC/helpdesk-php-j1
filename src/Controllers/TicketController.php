<?php
namespace App\Controllers;

use App\Entities\Ticket;
use App\Entities\User;
use App\Services\TicketService;
use InvalidArgumentException;
use RuntimeException;

class TicketController
{
    public function __construct(
        private TicketService $ticketService
    ) {
    }

    public function index(): array
    {
        return $this->ticketService->getAllTickets();
    }

    public function show(int $id): ?Ticket
    {
        try {
            return $this->ticketService->getTicket($id);
        } catch (RuntimeException $e) {
            echo "Erreur : " . $e->getMessage() . "\n";
            return null;
        }
    }

    public function create(string $title, string $description, User $creator): ?Ticket
    {
        try {
            return $this->ticketService->createTicket($title, $description, $creator);
        } catch (InvalidArgumentException $e) {
            echo "Erreur : " . $e->getMessage() . "\n";
            return null;
        }
    }

    public function close(int $id): ?Ticket
    {
        try {
            return $this->ticketService->closeTicket($id);
        } catch (RuntimeException $e) {
            echo "Erreur : " . $e->getMessage() . "\n";
            return null;
        }
    }
}
