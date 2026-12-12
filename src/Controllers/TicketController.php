<?php

namespace App\Controllers;

use App\Services\TicketService;
use InvalidArgumentException;
use PDOException;
use RuntimeException;

class TicketController
{
    public function __construct(
        private TicketService $service
    ) {}

    public function index(array $user): array
    {
        return $this->service->getTicketsForUser($user);
    }

    public function store(array $user): string
    {
        try {
            $this->service->createTicket(
                $_POST['title'] ?? '',
                $_POST['description'] ?? '',
                $_POST['priority'] ?? '',
                (int) $user['id']
            );
        } catch (InvalidArgumentException $e) {
            return $e->getMessage();
        } catch (PDOException $e) {
            return 'Erreur technique lors de l\'enregistrement.';
        }

        header('Location: index.php');
        exit;
    }

    public function updateStatus(array $user): string
    {
        try {
            $this->service->changeStatus(
                (int) ($_POST['id'] ?? 0),
                $_POST['status'] ?? '',
                $user
            );
        } catch (InvalidArgumentException $e) {
            return $e->getMessage();
        } catch (PDOException $e) {
            return 'Erreur technique lors de la modification.';
        } catch (RuntimeException $e) {
            return $e->getMessage();
        }

        header('Location: index.php');
        exit;
    }
}
