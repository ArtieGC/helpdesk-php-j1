<?php

namespace App\Services;

use App\Exceptions\TicketNotFoundException;
use App\Repositories\TicketRepository;
use InvalidArgumentException;
use RuntimeException;

class TicketService
{
    private array $priorities = ['low', 'normal', 'high', 'urgent'];
    private array $statuses = ['open', 'in_progress', 'waiting', 'closed'];

    public function __construct(
        private TicketRepository $repository
    ) {}

    public function createTicket(string $title, string $description, string $priority, int $userId): int
    {
        if (trim($title) === '') {
            throw new InvalidArgumentException('Le titre est obligatoire.');
        }

        if (mb_strlen($title) > 180) {
            throw new InvalidArgumentException('Le titre ne doit pas dépasser 180 caractères.');
        }

        if (strlen(trim($description)) < 10) {
            throw new InvalidArgumentException('La description est trop courte.');
        }

        if (!in_array($priority, $this->priorities, true)) {
            throw new InvalidArgumentException('Priorité invalide.');
        }

        return $this->repository->create($title, $description, $priority, 'open', $userId);
    }

    public function getTicketsForUser(array $user): array
    {
        if ($user['role'] === 'user') {
            return $this->repository->findByUserId((int) $user['id']);
        }

        return $this->repository->findAll();
    }

    public function getTicket(int $id, array $user): array
    {
        $ticket = $this->repository->findById($id);

        if ($ticket === null) {
            throw new TicketNotFoundException('Ticket introuvable.');
        }

        if ($user['role'] === 'user' && (int) $ticket['user_id'] !== (int) $user['id']) {
            throw new RuntimeException('Accès refusé à ce ticket.');
        }

        return $ticket;
    }

    public function changeStatus(int $id, string $status, array $user): bool
    {
        $ticket = $this->getTicket($id, $user);

        if ($user['role'] === 'user') {
            throw new RuntimeException('Seuls les techniciens et les administrateurs peuvent modifier le statut.');
        }

        if (!in_array($status, $this->statuses, true)) {
            throw new InvalidArgumentException('Statut invalide.');
        }

        return $this->repository->update(
            $id,
            $ticket['title'],
            $ticket['description'],
            $ticket['priority'],
            $status
        );
    }
}
