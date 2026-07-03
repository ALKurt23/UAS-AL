<?php

require_once __DIR__ . "/../config/Database.php";

class User
{
    private $conn;
    private $table = "users";

    public function __construct()
    {
        $database = new Database();
        $this->conn = $database->connect();
    }

    // REGISTER USER
    public function register($username, $password)
    {
        $password = password_hash($password, PASSWORD_DEFAULT);

        $query = "INSERT INTO {$this->table} (username, password) VALUES (?, ?)";

        $stmt = $this->conn->prepare($query);
        $stmt->bind_param("ss", $username, $password);

        return $stmt->execute();
    }

    // AMBIL DATA USER BERDASARKAN USERNAME
    public function getUserByUsername($username)
    {
        $query = "SELECT * FROM {$this->table} WHERE username = ?";

        $stmt = $this->conn->prepare($query);
        $stmt->bind_param("s", $username);
        $stmt->execute();

        return $stmt->get_result()->fetch_assoc();
    }
}