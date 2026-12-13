<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Helpdesk - <?= htmlspecialchars($pageTitle, ENT_QUOTES, 'UTF-8') ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
    <nav class="navbar bg-dark" data-bs-theme="dark">
        <div class="container">
            <a class="navbar-brand" href="index.php">Helpdesk</a>
            <?php if (isset($_SESSION['user'])): ?>
                <div class="d-flex flex-wrap align-items-center gap-2">
                    <a class="btn btn-outline-light btn-sm" href="index.php">Tickets</a>
                    <a class="btn btn-outline-light btn-sm" href="create.php">Nouveau ticket</a>
                    <span class="navbar-text">
                        <?= htmlspecialchars($_SESSION['user']['firstname'] . ' ' . $_SESSION['user']['lastname'] . ' (' . $_SESSION['user']['role'] . ')', ENT_QUOTES, 'UTF-8') ?>
                    </span>
                    <a class="btn btn-light btn-sm" href="logout.php">Se déconnecter</a>
                </div>
            <?php endif; ?>
        </div>
    </nav>

    <main class="container py-4">
