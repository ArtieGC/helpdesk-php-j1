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
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Helpdesk - Connexion</title>
</head>
<body>
    <h1>Connexion</h1>

    <?php if ($error !== ''): ?>
        <p><?= htmlspecialchars($error, ENT_QUOTES, 'UTF-8') ?></p>
    <?php endif; ?>

    <form method="POST" action="login.php">
        <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($_SESSION['csrf_token'], ENT_QUOTES, 'UTF-8') ?>">
        <label>E-mail <input type="email" name="email" required></label>
        <label>Mot de passe <input type="password" name="password" required></label>
        <button type="submit">Se connecter</button>
    </form>
</body>
</html>
