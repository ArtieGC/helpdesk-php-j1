<?php require __DIR__ . '/../layout/header.php'; ?>

<h1 class="mb-4">Erreur</h1>

<div class="alert alert-danger"><?= htmlspecialchars($error, ENT_QUOTES, 'UTF-8') ?></div>

<a class="btn btn-secondary" href="index.php">Retour à la liste</a>

<?php require __DIR__ . '/../layout/footer.php'; ?>
