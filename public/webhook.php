<?php
declare(strict_types=1);

// Minimal autoloader
spl_autoload_register(function (string $class): void {
    $prefix = 'App\\';
    if (!str_starts_with($class, $prefix)) return;

    $relative = substr($class, strlen($prefix));
    $path = __DIR__ . '/../src/' . str_replace('\\', '/', $relative) . '.php';
    if (file_exists($path)) require $path;
});

use App\Logger;
use App\Shopify\HmacValidator;
use App\Shopify\OrderProcessor;
use App\Integrations\CrmClient;

header('Content-Type: application/json');

$envPath = __DIR__ . '/../.env';
if (file_exists($envPath)) {
    foreach (file($envPath, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES) as $line) {
        $line = trim($line);
        if ($line === '' || str_starts_with($line, '#') || !str_contains($line, '=')) continue;
        [$k, $v] = explode('=', $line, 2);
        putenv(trim($k) . '=' . trim($v));
    }
}

$secret = getenv('SHOPIFY_WEBHOOK_SECRET') ?: '';
$logPath = getenv('LOG_PATH') ?: (__DIR__ . '/../storage/logs/app.log');

$logger = new Logger($logPath);

// Shopify sends HMAC signature here
$hmac = $_SERVER['HTTP_X_SHOPIFY_HMAC_SHA256'] ?? '';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo json_encode(['error' => 'Method Not Allowed'], JSON_UNESCAPED_SLASHES);
    exit;
}

$rawBody = file_get_contents('php://input') ?: '';

if (!HmacValidator::validate($rawBody, $hmac, $secret)) {
    $logger->error('Invalid Shopify HMAC', ['hmac_present' => $hmac !== '']);
    http_response_code(401);
    echo json_encode(['error' => 'Invalid HMAC'], JSON_UNESCAPED_SLASHES);
    exit;
}

$order = json_decode($rawBody, true);
if (!is_array($order)) {
    http_response_code(400);
    echo json_encode(['error' => 'Invalid JSON'], JSON_UNESCAPED_SLASHES);
    exit;
}

// CRM client is optional; safe demo
$crmBase = getenv('CRM_BASE_URL') ?: '';
$crmKey  = getenv('CRM_API_KEY') ?: '';
$crm = ($crmBase && $crmKey) ? new CrmClient($crmBase, $crmKey) : null;

$processor = new OrderProcessor($logger, $crm);
$processor->handleOrderCreated($order);

http_response_code(200);
echo json_encode(['status' => 'ok'], JSON_UNESCAPED_SLASHES);