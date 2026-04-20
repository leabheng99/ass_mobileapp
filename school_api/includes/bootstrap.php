<?php
declare(strict_types=1);

// Capture any accidental output (like warnings or notices)
ob_start();

// Ensure clean JSON output even on errors
ini_set('display_errors', '0');
error_reporting(E_ALL);

header('Content-Type: application/json; charset=utf-8');

/**
 * Enhanced JSON Response function
 * @param array<string, mixed> $payload
 */
function json_response(int $code, array $payload): never {
    // Clear any previous output (ob_start) to ensure only JSON is sent
    while (ob_get_level() > 0) {
        ob_end_clean();
    }
    http_response_code($code);
    echo json_encode($payload, JSON_UNESCAPED_UNICODE);
    exit;
}

// Global shutdown handler to catch fatal errors and return JSON
register_shutdown_function(function() {
    $error = error_get_last();
    if ($error !== null && in_array($error['type'], [E_ERROR, E_PARSE, E_CORE_ERROR, E_COMPILE_ERROR])) {
        while (ob_get_level() > 0) {
            ob_end_clean();
        }
        http_response_code(500);
        echo json_encode([
            'status' => 'error',
            'message' => 'Internal Server Error: ' . $error['message'],
            'file' => basename($error['file']),
            'line' => $error['line']
        ], JSON_UNESCAPED_UNICODE);
    }
});

session_start([
    'cookie_samesite' => 'Lax',
    'cookie_httponly' => true,
]);

require_once __DIR__ . '/../config/database.php';

function require_login(): void {
    if (empty($_SESSION['user_id'])) {
        json_response(401, ['status' => 'error', 'message' => 'Not authenticated']);
    }
}

/** @return array<string, mixed> */
function read_json_body(): array {
    $raw = file_get_contents('php://input');
    $data = json_decode($raw ?: '{}', true);
    return is_array($data) ? $data : [];
}
