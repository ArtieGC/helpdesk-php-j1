<?php

require_once __DIR__ . '/../vendor/autoload.php';

use App\Database\Database;
use App\Repositories\UserRepository;
use App\Services\AuthService;

session_start();

if (empty($_SESSION['csrf_token'])) {
    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
}

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $token = $_POST['csrf_token'] ?? '';

    if (!is_string($token) || !hash_equals($_SESSION['csrf_token'] ?? '', $token)) {
        http_response_code(403);
        exit('Requete non autorisee.');
    }

    try {
        $authService = new AuthService(new UserRepository(Database::getConnection()));
    } catch (RuntimeException $e) {
        http_response_code(500);
        exit($e->getMessage());
    }

    $user = $authService->authenticate($_POST['email'] ?? '', $_POST['password'] ?? '');

    if ($user === null) {
        $error = 'Identifiants invalides.';
    } else {
        session_regenerate_id(true);

        $_SESSION['user'] = [
            'id' => $user['id'],
            'firstname' => $user['firstname'],
            'lastname' => $user['lastname'],
            'email' => $user['email'],
            'role' => $user['role']
        ];

        header('Location: index.php');
        exit;
    }
}

$pageTitle = 'Connexion';

require __DIR__ . '/../views/layout/header.php';
?>
<h1 class="mb-4">Connexion</h1>

<form method="POST" action="login.php">
    <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($_SESSION['csrf_token'], ENT_QUOTES, 'UTF-8') ?>">

    <?php if ($error !== ''): ?>
        <div class="alert alert-danger"><?= htmlspecialchars($error, ENT_QUOTES, 'UTF-8') ?></div>
    <?php endif; ?>

    <div class="mb-3">
        <label for="email" class="form-label">E-mail</label>
        <input type="email" class="form-control" id="email" name="email" required>
    </div>

    <div class="mb-3">
        <label for="password" class="form-label">Mot de passe</label>
        <input type="password" class="form-control" id="password" name="password" required>
    </div>

    <button type="submit" class="btn btn-primary">Se connecter</button>
</form>

<?php require __DIR__ . '/../views/layout/footer.php'; ?>
