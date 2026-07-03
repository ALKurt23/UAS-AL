<?php
session_start();

if (!isset($_SESSION['login'])) {
    header("Location: ../auth/login.php");
    exit;
}

require_once "../../models/Book.php";
require_once "../../config/Database.php";

$book = new Book();

if (isset($_GET['search']) && $_GET['search'] != "") {

    $keyword = $_GET['search'];

    $database = new Database();
    $conn = $database->connect();

    $query = "SELECT * FROM books
              WHERE judul LIKE '%$keyword%'
              ORDER BY id DESC";

    $data = $conn->query($query);

} else {
    $data = $book->getAllBooks();
}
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
            background: #f5f6fa;
        }

        .navbar {
            background: #0f0f0f !important;
        }

        .table {
            background: white;
            border-radius: 10px;
            overflow: hidden;
        }

        .btn {
            border-radius: 8px;
        }

        .card-soft {
            background: white;
            border-radius: 15px;
            padding: 20px;
            box-shadow: 0 5px 20px rgba(0,0,0,0.05);
        }

        .img-thumbnail {
            border-radius: 10px;
        }
    </style>
</head>

<body>

<!-- NAVBAR HITAM -->
<nav class="navbar navbar-dark shadow-sm">
    <div class="container">

        <a class="navbar-brand fw-bold">
            📚 Perpustakaan Digital
        </a>

        <div class="d-flex gap-2">

            <a href="../../index.php" class="btn btn-outline-light btn-sm">
                🏠 Dashboard
            </a>

            <a href="../auth/logout.php" class="btn btn-danger btn-sm"
               onclick="return confirm('Yakin mau logout?')">
                🚪 Logout
            </a>

        </div>

    </div>
</nav>

<div class="card-soft mb-3 d-flex justify-content-between align-items-center">

    <h4 class="mb-0">📚 Data Buku</h4>

    <div class="d-flex gap-2">

        <a href="create.php" class="btn btn-dark">
            ➕ Tambah Buku
        </a>

        <a href="../../controllers/export_pdf.php" class="btn btn-danger">
            📄 Export PDF
        </a>

        <a href="../../controllers/export_excel.php" class="btn btn-success">
            📊 Export Excel
        </a>

    </div>

</div>

    <!-- SEARCH -->
    <form method="GET" class="mb-3">

        <div class="input-group shadow-sm">

            <input type="text"
                   name="search"
                   class="form-control"
                   placeholder="🔍 Cari judul buku..."
                   value="<?= $_GET['search'] ?? '' ?>">

            <button class="btn btn-primary">
                Cari
            </button>

            <a href="index.php" class="btn btn-outline-danger">
                Reset
            </a>

        </div>

    </form>

    <!-- TABLE -->
    <div class="card-soft">

        <div class="table-responsive">

            <table class="table table-hover align-middle">

                <thead class="table-dark">
                    <tr>
                        <th>ID</th>
                        <th>Cover</th>
                        <th>Judul</th>
                        <th>Penulis</th>
                        <th>Penerbit</th>
                        <th>Tahun</th>
                        <th>Aksi</th>
                        
                    </tr>
                </thead>

                <tbody>

                <?php if ($data->num_rows > 0): ?>

                    <?php while ($row = $data->fetch_assoc()) : ?>

                        <tr>

                            <td><?= $row['id']; ?></td>

                            <td width="90">

                                <?php if (!empty($row['cover'])) : ?>
                                    <img src="../../uploads/<?= $row['cover']; ?>"
                                         width="60"
                                         class="img-thumbnail">
                                <?php else : ?>
                                    <span class="text-muted">-</span>
                                <?php endif; ?>

                            </td>

                            <td class="fw-semibold"><?= $row['judul']; ?></td>
                            <td><?= $row['penulis']; ?></td>
                            <td><?= $row['penerbit']; ?></td>
                            <td><?= $row['tahun']; ?></td>

                            <td class="d-flex gap-1">

                                <a href="edit.php?id=<?= $row['id']; ?>" class="btn btn-warning btn-sm">
                                    ✏️ Edit
                                </a>

                                <a href="../../controllers/BookController.php?action=delete&id=<?= $row['id']; ?>"
                                   class="btn btn-danger btn-sm"
                                   onclick="return confirm('Yakin ingin menghapus buku ini?')">
                                    🗑️ Hapus
                                </a>

                            

                            </td>

                        </tr>

                    <?php endwhile; ?>

                <?php else : ?>

                    <tr>
                        <td colspan="7" class="text-center text-muted py-4">
                            Data tidak ditemukan
                        </td>
                    </tr>

                <?php endif; ?>

                </tbody>

            </table>

        </div>

    </div>

</div>

<!-- FOOTER -->
<footer class="text-center mt-4 mb-3 text-muted small">
    <hr>
    © 2026 Perpustakaan Digital - Alvito Alfath
</footer>

</body>
</html>