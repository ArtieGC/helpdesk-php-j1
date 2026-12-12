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
$message = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $token = $_POST['csrf_token'] ?? '';

    if (!is_string($token) || !hash_equals($_SESSION['csrf_token'] ?? '', $token)) {
        http_response_code(403);
        exit('Requete non autorisee.');
    }

    if (($_POST['action'] ?? '') === 'status') {
        $message = $controller->updateStatus($user);
    } else {
        $message = $controller->store($user);
    }
}

$tickets = $controller->index($user);
$csrf = htmlspecialchars($_SESSION['csrf_token'], ENT_QUOTES, 'UTF-8');
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Helpdesk - Tickets</title>
</head>
<body>
    <p>
        <?= htmlspecialchars($user['firstname'] . ' ' . $user['lastname'] . ' (' . $user['role'] . ')', ENT_QUOTES, 'UTF-8') ?>
        - <a href="logout.php">Se déconnecter</a>
    </p>

    <?php if ($message !== ''): ?>
        <p><?= htmlspecialchars($message, ENT_QUOTES, 'UTF-8') ?></p>
    <?php endif; ?>

    <h1>Nouveau ticket</h1>
    <form method="POST" action="index.php">
        <input type="hidden" name="csrf_token" value="<?= $csrf ?>">
        <label>Titre <input type="text" name="title" required maxlength="180"></label>
        <label>Description <textarea name="description" required></textarea></label>
        <label>Priorité
            <select name="priority">
                <option value="low">low</option>
                <option value="normal" selected>normal</option>
                <option value="high">high</option>
                <option value="urgent">urgent</option>
            </select>
        </label>
        <button type="submit">Créer le ticket</button>
    </form>

    <h1>Tickets</h1>
    <table>
        <tr>
            <th>ID</th>
            <th>Titre</th>
            <th>Description</th>
            <th>Priorité</th>
            <th>Statut</th>
            <th>Créé le</th>
            <th>Action</th>
        </tr>
        <?php foreach ($tickets as $ticket): ?>
            <tr>
                <td><?= (int) $ticket['id'] ?></td>
                <td><?= htmlspecialchars($ticket['title'], ENT_QUOTES, 'UTF-8') ?></td>
                <td><?= htmlspecialchars($ticket['description'], ENT_QUOTES, 'UTF-8') ?></td>
                <td><?= htmlspecialchars($ticket['priority'], ENT_QUOTES, 'UTF-8') ?></td>
                <td><?= htmlspecialchars($ticket['status'], ENT_QUOTES, 'UTF-8') ?></td>
                <td><?= htmlspecialchars($ticket['created_at'], ENT_QUOTES, 'UTF-8') ?></td>
                <td>
                    <?php if ($user['role'] !== 'user'): ?>
                        <form method="POST" action="index.php">
                            <input type="hidden" name="csrf_token" value="<?= $csrf ?>">
                            <input type="hidden" name="action" value="status">
                            <input type="hidden" name="id" value="<?= (int) $ticket['id'] ?>">
                            <select name="status">
                                <option value="open">open</option>
                                <option value="in_progress">in_progress</option>
                                <option value="waiting">waiting</option>
                                <option value="closed">closed</option>
                            </select>
                            <button type="submit">Modifier</button>
                        </form>
                    <?php endif; ?>
                </td>
            </tr>
        <?php endforeach; ?>
    </table>
</body>
</html>
