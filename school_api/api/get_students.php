<?php
declare(strict_types=1);

require_once __DIR__ . '/../includes/bootstrap.php';
require_login();

/**
 * Endpoint for fetching all students.
 * Method: GET
 */

if ($_SERVER['REQUEST_METHOD'] !== 'GET') {
    json_response(405, ['status' => 'error', 'message' => 'Method not allowed. Use GET.']);
}

try {
    $stmt = $pdo->query(
        'SELECT student_id, name, gender, DATE_FORMAT(date_of_birth, "%Y-%m-%d") AS date_of_birth, `class`, phone, address FROM students ORDER BY id DESC'
    );
    $rows = $stmt->fetchAll();
    
    // Always wrap in a JSON array for the mobile app
    echo json_encode($rows ?: [], JSON_UNESCAPED_UNICODE);
    exit;
} catch (PDOException $e) {
    json_response(500, ['status' => 'error', 'message' => 'Database error: ' . $e->getMessage()]);
}
