<?php

namespace App\Repositories;

use PDO;

class UserRepository
{
    public function __construct(
        private PDO $pdo
    ) {}

    public function findByEmail(string $email): ?array
    {
        $statement = $this->pdo->prepare('SELECT * FROM users WHERE email = :email LIMIT 1');
        $statement->execute([
            'email' => $email
        ]);

        $user = $statement->fetch();

        return $user ?: null;
    }
}
