<?php

header("Content-Type: application/json; charset=UTF-8");

require_once __DIR__ . "/Database.php";
require_once __DIR__ . "/Buku.php";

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
            handleGet($buku, $id);
            break;

        case "POST":
            handlePost($buku, $body);
            break;

        case "PUT":
            handlePut($buku, $id, $body);
            break;

        case "DELETE":
            handleDelete($buku, $id);
            break;

        default:
            sendResponse(405, ["error" => "Method tidak diizinkan"]);
    }
} catch (PDOException) {
    sendResponse(500, ["error" => "Terjadi kesalahan pada server basis data"]);
}