<?php

namespace App\Controllers;

use App\Exceptions\TicketNotFoundException;
use App\Services\TicketService;
use InvalidArgumentException;
use PDOException;
use RuntimeException;
use Throwable;

class TicketController
{
    public function __construct(
        private TicketService $service
    ) {}

    public function index(array $user): array
    {
        return $this->service->getTicketsForUser($user);
    }

    public function show(array $user): array
    {
        try {
            return $this->service->getTicket((int) ($_GET['id'] ?? 0), $user);
        } catch (PDOException $e) {
            http_response_code(500);
            $error = 'Erreur technique lors de la consultation.';
        } catch (TicketNotFoundException $e) {
            http_response_code(404);
            $error = $e->getMessage();
        } catch (RuntimeException $e) {
            http_response_code(403);
            $error = $e->getMessage();
        }

        $pageTitle = 'Erreur';
        require __DIR__ . '/../../views/errors/error.php';
        exit;
    }

    public function store(array $user): string
    {
        try {
            $id = $this->service->createTicket(
                $_POST['title'] ?? '',
                $_POST['description'] ?? '',
                $_POST['priority'] ?? '',
                (int) $user['id']
            );
        } catch (InvalidArgumentException $e) {
            return $e->getMessage();
        } catch (Throwable $e) {
            error_log((string) $e);

            return 'Erreur technique lors de l\'enregistrement.';
        }

        $_SESSION['success'] = 'Le ticket n°' . $id . ' a été créé.';
        header('Location: index.php');
        exit;
    }

    public function updateStatus(array $user): string
    {
        $id = (int) ($_POST['id'] ?? 0);

        try {
            $this->service->changeStatus(
                $id,
                $_POST['status'] ?? '',
                $user
            );
        } catch (InvalidArgumentException $e) {
            return $e->getMessage();
        } catch (PDOException $e) {
            return 'Erreur technique lors de la modification.';
        } catch (RuntimeException $e) {
            return $e->getMessage();
        } catch (Throwable $e) {
            error_log((string) $e);

            return 'Erreur technique lors de la modification.';
        }

        $_SESSION['success'] = 'Le statut du ticket n°' . $id . ' a été modifié.';
        header('Location: index.php');
        exit;
    }
}
