<?php

require_once __DIR__ . '/../vendor/autoload.php';

use App\Controllers\TicketController;
use App\Database\Database;
use App\Repositories\TicketRepository;
use App\Services\TicketService;

session_start();

if (!isset($_SESSION['user'])) {
    header('Location: login.php');
    exit;
}

try {
    $pdo = Database::getConnection();
} catch (RuntimeException $e) {
    http_response_code(500);
    exit($e->getMessage());
}

$controller = new TicketController(new TicketService(new TicketRepository($pdo)));
$ticket = $controller->show($_SESSION['user']);

$statusColors = ['open' => 'primary', 'in_progress' => 'warning', 'waiting' => 'secondary', 'closed' => 'success'];
$priorityColors = ['low' => 'secondary', 'normal' => 'info', 'high' => 'warning', 'urgent' => 'danger'];
$pageTitle = 'Ticket n°' . (int) $ticket['id'];

require __DIR__ . '/../views/layout/header.php';
?>
<h1 class="mb-4">Ticket n°<?= (int) $ticket['id'] ?></h1>

<div class="card shadow-sm text-break">
    <div class="card-body">
        <h2 class="h4 card-title"><?= htmlspecialchars($ticket['title'], ENT_QUOTES, 'UTF-8') ?></h2>
        <p>
            Priorité : <span class="badge text-bg-<?= $priorityColors[$ticket['priority']] ?>"><?= htmlspecialchars($ticket['priority'], ENT_QUOTES, 'UTF-8') ?></span>
            Statut : <span class="badge text-bg-<?= $statusColors[$ticket['status']] ?>"><?= htmlspecialchars($ticket['status'], ENT_QUOTES, 'UTF-8') ?></span>
        </p>
        <p class="card-text"><?= htmlspecialchars($ticket['description'], ENT_QUOTES, 'UTF-8') ?></p>
        <p class="text-muted mb-0">
            Créé le <?= htmlspecialchars($ticket['created_at'], ENT_QUOTES, 'UTF-8') ?>,
            mis à jour le <?= htmlspecialchars($ticket['updated_at'], ENT_QUOTES, 'UTF-8') ?>
        </p>
    </div>
</div>

<a class="btn btn-secondary mt-3" href="index.php">Retour à la liste</a>

<?php require __DIR__ . '/../views/layout/footer.php'; ?>
