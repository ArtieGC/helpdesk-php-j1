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

$controller = new TicketController(new TicketService(new TicketRepository($pdo)));
$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $token = $_POST['csrf_token'] ?? '';

    if (!is_string($token) || !hash_equals($_SESSION['csrf_token'] ?? '', $token)) {
        http_response_code(403);
        exit('Requete non autorisee.');
    }

    $error = $controller->store($_SESSION['user']);
}

$pageTitle = 'Nouveau ticket';

require __DIR__ . '/../views/layout/header.php';
?>
<h1 class="mb-4">Nouveau ticket</h1>

<form method="POST" action="create.php">
    <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($_SESSION['csrf_token'], ENT_QUOTES, 'UTF-8') ?>">

    <?php if ($error !== ''): ?>
        <div class="alert alert-danger"><?= htmlspecialchars($error, ENT_QUOTES, 'UTF-8') ?></div>
    <?php endif; ?>

    <div class="mb-3">
        <label for="title" class="form-label">Titre</label>
        <input type="text" class="form-control" id="title" name="title" required maxlength="180">
    </div>

    <div class="mb-3">
        <label for="description" class="form-label">Description (10 caractères minimum)</label>
        <textarea class="form-control" id="description" name="description" rows="4" required></textarea>
    </div>

    <div class="mb-3">
        <label for="priority" class="form-label">Priorité</label>
        <select class="form-select" id="priority" name="priority">
            <option value="low">low</option>
            <option value="normal" selected>normal</option>
            <option value="high">high</option>
            <option value="urgent">urgent</option>
        </select>
    </div>

    <button type="submit" class="btn btn-primary">Créer le ticket</button>
    <a class="btn btn-secondary" href="index.php">Annuler</a>
</form>

<?php require __DIR__ . '/../views/layout/footer.php'; ?>
