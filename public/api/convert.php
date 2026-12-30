<?php
// GET /api/convert.php?from=EUR&to=USD&amount=100  ->  {"date":"...","rate":...,"result":...}
require __DIR__ . '/../../vendor/autoload.php';

use App\FrankfurterClient;
use App\Rates;

header('Content-Type: application/json');

$from = $_GET['from'] ?? 'EUR';
$to = $_GET['to'] ?? 'USD';
$amount = $_GET['amount'] ?? '1';

if (!is_string($from) || !is_string($to) || !Rates::isValid($from, $to, $amount)) {
    http_response_code(400);
    echo json_encode(['error' => 'Pick two different currencies and an amount above 0.']);
    exit;
}

try {
    $raw = (new FrankfurterClient())->latest($from, $to);
    echo json_encode(Rates::convert($raw, $to, (float) $amount));
} catch (Throwable $e) {
    http_response_code(502);   // the API behind us failed
    echo json_encode(['error' => $e->getMessage()]);
}
