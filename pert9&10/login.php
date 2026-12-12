<?php

header('Content-Type: application/json; charset=UTF-8');

require_once __DIR__ . '/Database.php';

function sendLoginResponse(int $status, mixed $data): never
{
    http_response_code($status);
    echo json_encode($data, JSON_UNESCAPED_UNICODE);
    exit;
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    sendLoginResponse(405, ['error' => 'Method tidak diizinkan']);
}

$input = json_decode(file_get_contents('php://input'), true);
if (!is_array($input)) {
    $input = $_POST;
}

$username = trim((string) ($input['username'] ?? ''));
$password = (string) ($input['password'] ?? '');

if ($username === '' || $password === '') {
    sendLoginResponse(400, ['error' => 'Username dan password wajib diisi']);
}

try {
    $pdo = (new Database())->connect();

    $stmt = $pdo->prepare('SELECT id, username, password FROM users WHERE username = ?');
    $stmt->execute([$username]);
    $user = $stmt->fetch();

    if (!$user || !password_verify($password, $user['password'])) {
        sendLoginResponse(401, ['error' => 'Login gagal']);
    }

    $token = bin2hex(random_bytes(32));
    $insert = $pdo->prepare(
        'INSERT INTO api_tokens (token, user_id, expired_at) VALUES (?, ?, DATE_ADD(NOW(), INTERVAL 1 HOUR))'
    );
    $insert->execute([$token, (int) $user['id']]);

    sendLoginResponse(200, ['token' => $token]);
} catch (PDOException) {
    sendLoginResponse(500, ['error' => 'Kesalahan server']);
}