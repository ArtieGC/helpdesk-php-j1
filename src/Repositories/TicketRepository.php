<?php

namespace App\Repositories;

use PDO;

class TicketRepository
{
    public function __construct(
        private PDO $pdo
    ) {}

    public function findAll(): array
    {
        $statement = $this->pdo->query('SELECT * FROM tickets ORDER BY created_at DESC');

        return $statement->fetchAll();
    }

    public function findById(int $id): ?array
    {
        $statement = $this->pdo->prepare('SELECT * FROM tickets WHERE id = :id');
        $statement->execute([
            'id' => $id
        ]);

        $ticket = $statement->fetch();

        return $ticket ?: null;
    }

    public function findByUserId(int $userId): array
    {
        $statement = $this->pdo->prepare(
            'SELECT * FROM tickets WHERE user_id = :user_id ORDER BY created_at DESC'
        );
        $statement->execute([
            'user_id' => $userId
        ]);

        return $statement->fetchAll();
    }

    public function create(
        string $title,
        string $description,
        string $priority,
        string $status,
        int $userId
    ): int {
        $statement = $this->pdo->prepare(
            'INSERT INTO tickets (title, description, priority, status, user_id)
            VALUES (:title, :description, :priority, :status, :user_id)'
        );
        $statement->execute([
            'title' => $title,
            'description' => $description,
            'priority' => $priority,
            'status' => $status,
            'user_id' => $userId
        ]);

        return (int) $this->pdo->lastInsertId();
    }

    public function update(
        int $id,
        string $title,
        string $description,
        string $priority,
        string $status
    ): bool {
        $statement = $this->pdo->prepare(
            'UPDATE tickets
            SET title = :title,
                description = :description,
                priority = :priority,
                status = :status
            WHERE id = :id'
        );

        return $statement->execute([
            'id' => $id,
            'title' => $title,
            'description' => $description,
            'priority' => $priority,
            'status' => $status
        ]);
    }

    public function delete(int $id): bool
    {
        $statement = $this->pdo->prepare('DELETE FROM tickets WHERE id = :id');
        $statement->execute([
            'id' => $id
        ]);

        return $statement->rowCount() > 0;
    }
}
