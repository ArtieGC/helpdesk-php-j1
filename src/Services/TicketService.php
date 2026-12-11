<?php
namespace App\Services;

use App\Entities\Ticket;
use App\Entities\User;
use App\Repositories\TicketRepositoryInterface;
use InvalidArgumentException;
use RuntimeException;

class TicketService
{
    public function __construct(
        private TicketRepositoryInterface $repository
    ) {
    }

    public function createTicket(string $title, string $description, User $creator): Ticket
    {
        if (trim($title) === "") {
            throw new InvalidArgumentException("Le titre est obligatoire.");
        }

        if (trim($description) === "") {
            throw new InvalidArgumentException("La description est obligatoire.");
        }

        // Pas encore de base de données : on prend le plus grand id existant + 1
        $id = 1;
        foreach ($this->repository->findAll() as $existingTicket) {
            $id = max($id, $existingTicket->getId() + 1);
        }

        $ticket = new Ticket($id, $title, $description, $creator, "normale", "ouvert");

        return $this->repository->save($ticket);
    }

    public function getTicket(int $id): Ticket
    {
        $ticket = $this->repository->findById($id);

        if ($ticket === null) {
            throw new RuntimeException("Ticket introuvable : identifiant " . $id . ".");
        }

        return $ticket;
    }

    public function getAllTickets(): array
    {
        return $this->repository->findAll();
    }

    public function closeTicket(int $id): Ticket
    {
        $ticket = $this->getTicket($id);

        if ($ticket->getStatus() === "ferme") {
            throw new RuntimeException("Le ticket " . $id . " est déjà fermé.");
        }

        $ticket->close();

        return $this->repository->save($ticket);
    }

    public function deleteTicket(int $id): void
    {
        if (!$this->repository->delete($id)) {
            throw new RuntimeException("Suppression impossible : ticket " . $id . " introuvable.");
        }
    }
}
