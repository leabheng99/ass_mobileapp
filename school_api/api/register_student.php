<?php
declare(strict_types=1);

require_once __DIR__ . '/../includes/bootstrap.php';
require_login();

/**
 * Endpoint for registering a new student.
 * Method: POST
 * Body: { student_id, name, gender, date_of_birth, class, phone, address }
 */

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    json_response(405, ['status' => 'error', 'message' => 'Method not allowed. Use POST.']);
}

$body = read_json_body();
$studentId = trim((string) ($body['student_id'] ?? ''));
$name = trim((string) ($body['name'] ?? ''));
$gender = strtolower(trim((string) ($body['gender'] ?? '')));
$dob = trim((string) ($body['date_of_birth'] ?? ''));
$class = isset($body['class']) ? trim((string) $body['class']) : '';
$phone = isset($body['phone']) ? trim((string) $body['phone']) : '';
$address = isset($body['address']) ? trim((string) $body['address']) : '';

if ($studentId === '' || $name === '' || !in_array($gender, ['male', 'female'], true)) {
    json_response(400, [
        'status' => 'error', 
        'message' => 'student_id, name, and gender (male/female) are required'
    ]);
}

$dobVal = $dob === '' ? null : $dob;
$classVal = $class === '' ? null : $class;
$phoneVal = $phone === '' ? null : $phone;
$addressVal = $address === '' ? null : $address;

try {
    $stmt = $pdo->prepare(
        'INSERT INTO students (student_id, name, gender, date_of_birth, `class`, phone, address) VALUES (?, ?, ?, ?, ?, ?, ?)'
    );
    $stmt->execute([$studentId, $name, $gender, $dobVal, $classVal, $phoneVal, $addressVal]);
    
    json_response(200, [
        'status' => 'success', 
        'message' => 'Student registered successfully', 
        'data' => $studentId
    ]);
} catch (PDOException $e) {
    if ((int) $e->errorInfo[1] === 1062) {
        json_response(409, ['status' => 'error', 'message' => "Student ID '{$studentId}' already exists"]);
    }
    json_response(500, ['status' => 'error', 'message' => 'Could not save student: ' . $e->getMessage()]);
}
