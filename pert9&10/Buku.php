<?php

class Buku
{
    public function __construct(private PDO $db)
    {
    }

    public function semua(): array
    {
        return $this->db->query("SELECT * FROM buku")->fetchAll();
    }

    public function cari(int $id): array|false
    {
        $stmt = $this->db->prepare("SELECT * FROM buku WHERE id = ?");
        $stmt->execute([$id]);
        return $stmt->fetch();
    }

    public function tambah(array $data): int
    {
        $stmt = $this->db->prepare(
            "INSERT INTO buku (judul, penulis, tahun) VALUES (?, ?, ?)"
        );
        $stmt->execute([
            trim((string) $data["judul"]),
            trim((string) $data["penulis"]),
            (int) $data["tahun"],
        ]);

        return (int) $this->db->lastInsertId();
    }

    public function ubah(int $id, array $data): bool
    {
        $existing = $this->cari($id);
        if (!$existing) {
            return false;
        }

        $judul = array_key_exists("judul", $data)
            ? trim((string) $data["judul"])
            : $existing["judul"];
        $penulis = array_key_exists("penulis", $data)
            ? trim((string) $data["penulis"])
            : $existing["penulis"];
        $tahun = array_key_exists("tahun", $data)
            ? (int) $data["tahun"]
            : (int) $existing["tahun"];

        $stmt = $this->db->prepare(
            "UPDATE buku SET judul = ?, penulis = ?, tahun = ? WHERE id = ?"
        );
        return $stmt->execute([$judul, $penulis, $tahun, $id]);
    }

    public function hapus(int $id): bool
    {
        $stmt = $this->db->prepare("DELETE FROM buku WHERE id = ?");
        return $stmt->execute([$id]);
    }
}