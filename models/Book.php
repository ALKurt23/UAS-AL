<?php

require_once __DIR__ . "/../config/Database.php";

class Book
{
    private $conn;
    private $table = "books";

    public function __construct()
    {
        $database = new Database();
        $this->conn = $database->connect();
    }

    // Menampilkan semua data buku
    public function getAllBooks()
    {
        $query = "SELECT * FROM {$this->table} ORDER BY id DESC";
        $result = $this->conn->query($query);

        return $result;
    }

    // Menambah buku
    public function create($judul, $penulis, $penerbit, $tahun, $cover)
    {
        $query = "INSERT INTO books (judul, penulis, penerbit, tahun, cover)
                  VALUES (?, ?, ?, ?, ?)";

        $stmt = $this->conn->prepare($query);
        $stmt->bind_param("sssis", $judul, $penulis, $penerbit, $tahun, $cover);

        return $stmt->execute();
    }

    // Mengambil 1 buku berdasarkan ID
    public function getById($id)
    {
        $query = "SELECT * FROM books WHERE id = ?";

        $stmt = $this->conn->prepare($query);
        $stmt->bind_param("i", $id);
        $stmt->execute();

        return $stmt->get_result()->fetch_assoc();
    }

    // Update buku
    public function update($id, $judul, $penulis, $penerbit, $tahun)
    {
        $query = "UPDATE books
                  SET judul=?, penulis=?, penerbit=?, tahun=?
                  WHERE id=?";

        $stmt = $this->conn->prepare($query);
        $stmt->bind_param("sssii", $judul, $penulis, $penerbit, $tahun, $id);

        return $stmt->execute();
    }

    // Hapus buku
    public function delete($id)
    {
        $query = "DELETE FROM books WHERE id=?";

        $stmt = $this->conn->prepare($query);
        $stmt->bind_param("i", $id);

        return $stmt->execute();
    }
}