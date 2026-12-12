<?php

require_once __DIR__ . '/../vendor/autoload.php';

use App\Database\Database;
use App\Repositories\UserRepository;
use App\Services\AuthService;

$auth = new AuthService(new UserRepository(Database::getConnection()));

$user = $auth->authenticate('camille@example.test', 'MotDePasseTest123!');
assert($user !== null);
assert($user['email'] === 'camille@example.test');
assert($user['password'] !== 'MotDePasseTest123!');

assert($auth->authenticate('inconnu@example.test', 'MotDePasseTest123!') === null);
assert($auth->authenticate('camille@example.test', 'MauvaisMotDePasse') === null);

echo "Tous les tests sont passés.\n";
