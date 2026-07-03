<?php
session_start();

if (!isset($_SESSION['login'])) {
    header("Location: /UAS-AL/views/auth/login.php");
    exit;
}

require_once "config/Database.php";

$database = new Database();
$conn = $database->connect();

$totalBuku = $conn->query("SELECT COUNT(*) AS total FROM books")->fetch_assoc()['total'];
$totalUser = $conn->query("SELECT COUNT(*) AS total FROM users")->fetch_assoc()['total'];
?>

<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Perpustakaan Digital</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        body {
            background: #f4f6f9;
        }

        .navbar {
            background: #0f0f0f !important;
        }

        .card {
            border-radius: 15px;
            border: none;
        }

        .stat-card {
            transition: 0.3s;
        }

        .stat-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 12px 25px rgba(0,0,0,0.15);
        }

        .btn-dark {
            border-radius: 10px;
        }
    </style>
</head>

<body>

<!-- NAVBAR -->
<nav class="navbar navbar-dark shadow-sm">
    <div class="container">

        <a class="navbar-brand fw-bold">
            📚 Perpustakaan Digital
        </a>

        <div class="d-flex gap-2">

            <a href="/UAS-AL/views/books/create.php" class="btn btn-outline-light btn-sm">
                ➕ Tambah Buku
            </a>

            <a href="/UAS-AL/views/books/index.php" class="btn btn-dark btn-sm">
                📖 Kelola Buku
            </a>

            <a href="/UAS-AL/auth/logout.php"
               class="btn btn-danger btn-sm"
               onclick="return confirm('Yakin mau logout?')">
                🚪 Logout
            </a>

        </div>

    </div>
</nav>

<!-- CONTENT -->
<div class="container py-4">

    <div class="text-center mb-4">
        <h3 class="fw-bold">📊 Dashboard Perpustakaan</h3>
        <p class="text-muted">
            Selamat datang, <span class="text-primary"><?= $_SESSION['username']; ?></span>
        </p>
    </div>

    <div class="row g-3">

        <div class="col-md-6">
            <div class="card stat-card shadow-sm text-center p-4">
                <h5>Total Buku</h5>
                <h1 class="text-primary fw-bold"><?= $totalBuku ?></h1>
            </div>
        </div>

        <div class="col-md-6">
            <div class="card stat-card shadow-sm text-center p-4">
                <h5>Total User</h5>
                <h1 class="text-success fw-bold"><?= $totalUser ?></h1>
            </div>
        </div>

    </div>

    <div class="mt-4 text-center">
        <a href="/UAS-AL/views/books/index.php" class="btn btn-dark px-4 py-2">
            📖 Kelola Buku
        </a>
    </div>

</div>

<!-- FOOTER -->
<footer class="text-center mt-4 mb-3 text-muted small">
    <hr>
    © 2026 Perpustakaan Digital - Alvito Alfath
</footer>

</body>
</html>