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

if (empty($_SESSION['csrf_token'])) {
    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
}

try {
    $pdo = Database::getConnection();
} catch (RuntimeException $e) {
    http_response_code(500);
    exit($e->getMessage());
}

$user = $_SESSION['user'];
$controller = new TicketController(new TicketService(new TicketRepository($pdo)));
$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $token = $_POST['csrf_token'] ?? '';

    if (!is_string($token) || !hash_equals($_SESSION['csrf_token'] ?? '', $token)) {
        http_response_code(403);
        exit('Requete non autorisee.');
    }

    $error = $controller->updateStatus($user);
}

$success = $_SESSION['success'] ?? '';
unset($_SESSION['success']);

$tickets = $controller->index($user);
$csrf = htmlspecialchars($_SESSION['csrf_token'], ENT_QUOTES, 'UTF-8');
$statuses = ['open', 'in_progress', 'waiting', 'closed'];
$statusColors = ['open' => 'primary', 'in_progress' => 'warning', 'waiting' => 'secondary', 'closed' => 'success'];
$priorityColors = ['low' => 'secondary', 'normal' => 'info', 'high' => 'warning', 'urgent' => 'danger'];
$pageTitle = 'Tickets';

require __DIR__ . '/../views/layout/header.php';
?>
<h1 class="mb-4">Tickets</h1>

<?php if ($success !== ''): ?>
    <div class="alert alert-success"><?= htmlspecialchars($success, ENT_QUOTES, 'UTF-8') ?></div>
<?php endif; ?>

<?php if ($error !== ''): ?>
    <div class="alert alert-danger"><?= htmlspecialchars($error, ENT_QUOTES, 'UTF-8') ?></div>
<?php endif; ?>

<div class="table-responsive">
    <table class="table table-striped table-hover align-middle">
        <thead class="table-dark">
            <tr>
                <th>ID</th>
                <th>Titre</th>
                <th>Priorité</th>
                <th>Statut</th>
                <th>Créé le</th>
                <th>Action</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($tickets as $ticket): ?>
                <tr>
                    <td><?= (int) $ticket['id'] ?></td>
                    <td><?= htmlspecialchars($ticket['title'], ENT_QUOTES, 'UTF-8') ?></td>
                    <td><span class="badge text-bg-<?= $priorityColors[$ticket['priority']] ?>"><?= htmlspecialchars($ticket['priority'], ENT_QUOTES, 'UTF-8') ?></span></td>
                    <td><span class="badge text-bg-<?= $statusColors[$ticket['status']] ?>"><?= htmlspecialchars($ticket['status'], ENT_QUOTES, 'UTF-8') ?></span></td>
                    <td><?= htmlspecialchars($ticket['created_at'], ENT_QUOTES, 'UTF-8') ?></td>
                    <td>
                        <div class="d-flex flex-wrap gap-2">
                            <a class="btn btn-sm btn-primary" href="show.php?id=<?= (int) $ticket['id'] ?>">Consulter</a>
                            <?php if ($user['role'] !== 'user'): ?>
                                <form method="POST" action="index.php" class="d-flex gap-2">
                                    <input type="hidden" name="csrf_token" value="<?= $csrf ?>">
                                    <input type="hidden" name="id" value="<?= (int) $ticket['id'] ?>">
                                    <label class="visually-hidden" for="status-<?= (int) $ticket['id'] ?>">Statut</label>
                                    <select class="form-select form-select-sm" id="status-<?= (int) $ticket['id'] ?>" name="status">
                                        <?php foreach ($statuses as $status): ?>
                                            <option value="<?= $status ?>" <?= $status === $ticket['status'] ? 'selected' : '' ?>><?= $status ?></option>
                                        <?php endforeach; ?>
                                    </select>
                                    <button type="submit" class="btn btn-sm btn-outline-secondary">Modifier</button>
                                </form>
                            <?php endif; ?>
                        </div>
                    </td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</div>

<?php require __DIR__ . '/../views/layout/footer.php'; ?>
