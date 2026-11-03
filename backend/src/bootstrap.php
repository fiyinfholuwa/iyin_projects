<?php
declare(strict_types=1);

require_once __DIR__ . '/Database.php';
require_once __DIR__ . '/JsonResponse.php';
require_once __DIR__ . '/Router.php';
require_once __DIR__ . '/PythonModelClient.php';
require_once __DIR__ . '/FraudService.php';

if (session_status() !== PHP_SESSION_ACTIVE) {
    session_set_cookie_params([
        'httponly' => true,
        'samesite' => 'Lax',
        'secure' => !empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off',
    ]);
    session_start();
}

use FraudGuard\Database;
use FraudGuard\FraudService;
use FraudGuard\PythonModelClient;

$projectRoot = dirname(__DIR__, 2);
$backendRoot = dirname(__DIR__);
$database = new Database();
$database->initialise($backendRoot . '/database/schema.sql');
$service = new FraudService($database, new PythonModelClient($projectRoot . '/python/model_service.py'));

