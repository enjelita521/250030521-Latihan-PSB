<?php

define('API_KEY', 'abc123');

function authApiKey(): void
{
    $key = $_SERVER['HTTP_X_API_KEY'] ?? '';
    if (!hash_equals(API_KEY, $key)) {
        sendResponse(401, ['error' => 'API key tidak valid']);
    }
}

function getAuthorizationHeader(): string
{
    if (!empty($_SERVER['HTTP_AUTHORIZATION'])) {
        return trim($_SERVER['HTTP_AUTHORIZATION']);
    }
    if (!empty($_SERVER['REDIRECT_HTTP_AUTHORIZATION'])) {
        return trim($_SERVER['REDIRECT_HTTP_AUTHORIZATION']);
    }
    if (function_exists('getallheaders')) {
        $headers = array_change_key_case(getallheaders(), CASE_LOWER);
        if (!empty($headers['authorization'])) {
            return trim($headers['authorization']);
        }
    }
    return '';
}

function authToken(PDO $pdo): void
{
    $authHeader = getAuthorizationHeader();
    if (!preg_match('/^Bearer\s+([A-Za-z0-9]+)$/', $authHeader, $matches)) {
        sendResponse(401, ['error' => 'Token tidak ada']);
    }

    $token = $matches[1];
    $stmt = $pdo->prepare(
        'SELECT 1 FROM api_tokens WHERE token = ? AND expired_at > NOW()'
    );
    $stmt->execute([$token]);

    if (!$stmt->fetch()) {
        sendResponse(401, ['error' => 'Token tidak valid atau kedaluwarsa']);
    }
}
[span_5](start_span)[span_5](end_span)[span_6](start_span)[span_6](end_span)[span_7](start_span)[span_7](end_span)[span_8](start_span)[span_8](end_span)

---

### 3. Endpoint Login (`login.php`)
Buat file `login.php` di folder `C:\xampp\htdocs\AA253\pert9&10\`:

php
<?php

header('Content-Type: application/json; charset=UTF-8');

require_once _DIR_ . '/Database.php';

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
[span_9](start_span)[span_9](end_span)[span_10](start_span)[span_10](end_span)

---

### 4. Perbarui `buku.php` (Pasang `authApiKey()` pada `GET` & `authToken($pdo)` pada `POST`, `PUT`, `DELETE`)
Update bagian `switch ($method)` di `buku.php` sehingga menjadi seperti berikut:

php
<?php

header("Content-Type: application/json; charset=UTF-8");

require_once _DIR_ . "/Database.php";
require_once _DIR_ . "/auth.php";
require_once _DIR_ . "/Buku.php";

function sendResponse(int $status, mixed $data): never
{
    http_response_code($status);
    echo json_encode($data, JSON_UNESCAPED_UNICODE);
    exit;
}

function validTahunEmpatDigit(mixed $tahun): bool
{
    if ($tahun === null || $tahun === "") {
        return false;
    }
    return preg_match("/^\d{4}$/", (string) $tahun) === 1;
}

function handleGet(Buku $buku, ?int $id): void
{
    if ($id === null) {
        sendResponse(200, $buku->semua());
    }

    $data = $buku->cari($id);
    if (!$data) {
        sendResponse(404, ["error" => "Data buku tidak ditemukan"]);
    }

    sendResponse(200, $data);
}

function handlePost(Buku $buku, array $body): void
{
    foreach (["judul", "penulis"] as $field) {
        if (!isset($body[$field]) || trim((string) $body[$field]) === "") {
            sendResponse(400, ["error" => "$field wajib diisi"]);
        }
    }

    if (!array_key_exists("tahun", $body) || !validTahunEmpatDigit($body["tahun"])) {
        sendResponse(422, ["error" => "Tahun harus berupa 4 digit angka"]);
    }

    $newId = $buku->tambah($body);
    sendResponse(201, [
        "id" => $newId,
        "pesan" => "Data buku berhasil ditambahkan",
    ]);
}

function handlePut(Buku $buku, ?int $id, array $body): void
{
    if (!$id || !$buku->cari($id)) {
        sendResponse(404, ["error" => "Data buku tidak ditemukan"]);
    }

    if (array_key_exists("judul", $body) && trim((string) $body["judul"]) === "") {
        sendResponse(400, ["error" => "judul tidak boleh kosong"]);
    }

    if (array_key_exists("penulis", $body) && trim((string) $body["penulis"]) === "") {
        sendResponse(400, ["error" => "penulis tidak boleh kosong"]);
    }

    if (array_key_exists("tahun", $body) && !validTahunEmpatDigit($body["tahun"])) {
        sendResponse(422, ["error" => "Tahun harus berupa 4 digit angka"]);
    }

    $buku->ubah($id, $body);
    sendResponse(200, ["pesan" => "Data buku berhasil diubah"]);
}

function handleDelete(Buku $buku, ?int $id): void
{
    if (!$id || !$buku->cari($id)) {
        sendResponse(404, ["error" => "Data buku tidak ditemukan"]);
    }

    $buku->hapus($id);
    sendResponse(200, ["pesan" => "Data buku berhasil dihapus"]);
}

try {
    $db = (new Database())->connect();
    $buku = new Buku($db);

    $method = $_SERVER["REQUEST_METHOD"] ?? "GET";
    $id = isset($_GET["id"]) && $_GET["id"] !== "" ? (int) $_GET["id"] : null;
    $rawBody = file_get_contents("php://input");
    $body = json_decode($rawBody ?: "[]", true);

    if ($rawBody !== "" && !is_array($body)) {
        sendResponse(400, ["error" => "Format JSON pada body tidak valid"]);
    }
    $body = is_array($body) ? $body : [];

    switch ($method) {
        case "GET":
            authApiKey();
            handleGet($buku, $id);
            break;

        case "POST":
            authToken($db);
            handlePost($buku, $body);
            break;

        case "PUT":
            authToken($db);
            handlePut($buku, $id, $body);
            break;

        case "DELETE":
            authToken($db);
            handleDelete($buku, $id);
            break;

        default:
            sendResponse(405, ["error" => "Method tidak diizinkan"]);
    }
} catch (PDOException) {
    sendResponse(500, ["error" => "Terjadi kesalahan pada server basis data"]);
}
```[span_11](start_span)[span_11](end_span)[span_12](start_span)[span_12](end_span)[span_13](start_span)[span_13](end_span)[span_14](start_span)[span_14](end_span)[span_15](start_span)[span_15](end_span)[span_16](start_span)[span_16](end_span)

---
