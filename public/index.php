<?php

declare(strict_types=1);

session_start();

spl_autoload_register(function (string $class): void {
    $prefix = 'App\\';
    if (str_starts_with($class, $prefix)) {
        $arquivo = __DIR__ . '/../app/' . str_replace('\\', '/', substr($class, strlen($prefix))) . '.php';
        if (is_file($arquivo)) {
            require $arquivo;
        }
    }
});

$config = require __DIR__ . '/../config/config.php';

if (!isset($_SESSION['csrf_token'])) {
    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $controller = new App\Controllers\DemandaController(
        new App\Validation\DemandaValidator(),
        new App\Services\DemandaService(
            new App\Repositories\PdoDemandaRepository($config['database']),
        ),
    );
    $controller->enviar($_POST);
}

$errors = $_SESSION['form_errors'] ?? [];
$old = $_SESSION['old_input'] ?? [];
$successMessage = $_SESSION['success_message'] ?? null;
unset($_SESSION['form_errors'], $_SESSION['old_input'], $_SESSION['success_message']);

require __DIR__ . '/../views/home.php';
