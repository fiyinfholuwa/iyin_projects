<?php
declare(strict_types=1);

require_once __DIR__ . '/src/bootstrap.php';

use FraudGuard\JsonResponse;
use FraudGuard\Router;

$path = parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH) ?: '/';
if (str_starts_with($path, '/api/')) {
    if ($path === '/api/session') {
        JsonResponse::send(['authenticated' => $service->sessionUser() !== null, 'user' => $service->sessionUser()]);
    }
    if ($path === '/api/login' && ($_SERVER['REQUEST_METHOD'] ?? 'GET') === 'POST') {
        try {
            $body = JsonResponse::body();
            JsonResponse::send(['authenticated' => true, 'user' => $service->login((string) ($body['email'] ?? ''), (string) ($body['password'] ?? ''))]);
        } catch (\InvalidArgumentException $exception) {
            JsonResponse::send(['error' => $exception->getMessage()], 422);
        }
    }
    if ($path === '/api/logout' && ($_SERVER['REQUEST_METHOD'] ?? 'GET') === 'POST') {
        $service->logout();
        JsonResponse::send(['authenticated' => false]);
    }
    if ($service->sessionUser() === null) JsonResponse::send(['error' => 'Authentication required.'], 401);
    $adminOnly = ($path === '/api/audit' || $path === '/api/models' || $path === '/api/models/retrain' || ($path === '/api/settings' && ($_SERVER['REQUEST_METHOD'] ?? '') === 'PATCH'));
    if ($adminOnly && !$service->hasRole('ADMIN_ANALYST')) JsonResponse::send(['error' => 'Administrator access required.'], 403);
    if ($path === '/api/import/template') {
        header('Content-Type: text/csv; charset=utf-8');
        header('Content-Disposition: attachment; filename="fraudguard-transaction-template.csv"');
        echo $service->templateCsv();
        exit;
    }
    $router = new Router();
    $router->get('/api/dashboard', fn() => $service->dashboard());
    $router->get('/api/cases', fn() => $service->cases($_GET));
    $router->get('/api/cases/{id}', fn(array $params) => $service->case((int) $params['id']));
    $router->post('/api/cases/{id}/decision', fn(array $params) => $service->decideCase((int) $params['id'], JsonResponse::body()));
    $router->post('/api/transactions/score', fn() => $service->scoreTransaction(JsonResponse::body()));
    $router->post('/api/import', fn() => $service->importTransactions($_FILES['file'] ?? []));
    $router->post('/api/login', fn() => ['authenticated' => true, 'user' => $service->sessionUser()]);
    $router->get('/api/settings', fn() => $service->settings());
    $router->patch('/api/settings', fn() => $service->updateSettings(JsonResponse::body()));
    $router->get('/api/reports', fn() => $service->report($_GET));
    $router->get('/api/audit', fn() => $service->audit());
    $router->get('/api/models', fn() => $service->models());
    $router->post('/api/models/retrain', fn() => $service->retrain());
    $router->dispatch($_SERVER['REQUEST_METHOD'] ?? 'GET', $path);
}

$frontendRoot = dirname(__DIR__) . '/frontend';
$requestedAsset = $path === '/' ? '/index.html' : $path;
$assetPath = realpath($frontendRoot . $requestedAsset);
$frontendRealPath = realpath($frontendRoot);

if ($assetPath !== false && $frontendRealPath !== false && str_starts_with($assetPath, $frontendRealPath . DIRECTORY_SEPARATOR) && is_file($assetPath)) {
    $mimeTypes = ['css' => 'text/css; charset=utf-8', 'js' => 'application/javascript; charset=utf-8', 'html' => 'text/html; charset=utf-8'];
    $extension = strtolower(pathinfo($assetPath, PATHINFO_EXTENSION));
    header('Content-Type: ' . ($mimeTypes[$extension] ?? 'application/octet-stream'));
    readfile($assetPath);
    exit;
}

http_response_code(404);
echo 'Frontend asset not found.';

