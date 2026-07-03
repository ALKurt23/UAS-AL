<?php
session_start();

if (!isset($_SESSION['login'])) {
    header("Location: ../auth/login.php");
    exit;
}

require_once "../../models/Book.php";

$book = new Book();

$id = $_GET['id'];
$data = $book->getById($id);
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

    .card {
        border-radius: 15px;
        border: none;
        animation: fadeIn 0.5s ease-in-out;
    }

    .btn {
        border-radius: 10px;
        transition: 0.2s;
    }

    .btn:hover {
        transform: translateY(-2px);
        box-shadow: 0 6px 15px rgba(0,0,0,0.15);
    }

    .form-control {
        border-radius: 10px;
        transition: 0.2s;
    }

    .form-control:focus {
        transform: scale(1.01);
        box-shadow: 0 0 8px rgba(0,0,0,0.15);
    }

    /* animasi masuk */
    @keyframes fadeIn {
        from {
            opacity: 0;
            transform: translateY(15px);
        }
        to {
            opacity: 1;
            transform: translateY(0);
        }
    }

    /* card hover halus */
    .card:hover {
        transform: translateY(-3px);
        transition: 0.3s;
        box-shadow: 0 10px 25px rgba(0,0,0,0.12);
    }
</style>

<body>

<!-- NAVBAR HITAM -->
<nav class="navbar navbar-dark shadow-sm">
    <div class="container">

        <a class="navbar-brand fw-bold">
            📚 Perpustakaan Digital
        </a>

        <div class="d-flex gap-2">

            <a href="index.php" class="btn btn-outline-light btn-sm">
                📖 Data Buku
            </a>

            <a href="../../index.php" class="btn btn-dark btn-sm border border-secondary">
                🏠 Dashboard
            </a>

            <a href="../auth/logout.php" class="btn btn-danger btn-sm"
               onclick="return confirm('Yakin mau logout?')">
                🚪 Logout
            </a>

        </div>

    </div>
</nav>

<!-- CONTENT -->
<div class="container py-4">

    <div class="row justify-content-center">

        <div class="col-md-7">

            <div class="card shadow-sm">

                <div class="card-header bg-warning text-dark">
                    <h4 class="mb-0">✏️ Edit Buku</h4>
                </div>

                <div class="card-body">

                    <form action="../../controllers/BookController.php?action=update" method="POST">

                        <input type="hidden" name="id" value="<?= $data['id']; ?>">

                        <div class="mb-3">
                            <label class="form-label">Judul Buku</label>
                            <input type="text"
                                   name="judul"
                                   class="form-control"
                                   value="<?= $data['judul']; ?>"
                                   required>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Penulis</label>
                            <input type="text"
                                   name="penulis"
                                   class="form-control"
                                   value="<?= $data['penulis']; ?>"
                                   required>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Penerbit</label>
                            <input type="text"
                                   name="penerbit"
                                   class="form-control"
                                   value="<?= $data['penerbit']; ?>"
                                   required>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Tahun Terbit</label>
                            <input type="number"
                                   name="tahun"
                                   class="form-control"
                                   value="<?= $data['tahun']; ?>"
                                   min="1900"
                                   max="<?= date('Y') ?>"
                                   required>
                        </div>

                        <div class="d-flex justify-content-between">

                            <a href="index.php" class="btn btn-secondary px-4">
                                ← Kembali
                            </a>

                            <div class="d-flex gap-2">

                            <button type="button" class="btn btn-outline-warning px-4" onclick="clearForm()">
                                    🧹 Clear
                                </button>

                                <script>
                                function clearForm() {
                                    document.querySelector("input[name='judul']").value = "";
                                    document.querySelector("input[name='penulis']").value = "";
                                    document.querySelector("input[name='penerbit']").value = "";
                                    document.querySelector("input[name='tahun']").value = "";
                                }
                                </script>

                                <button type="submit" class="btn btn-success px-4">
                                    💾 Update Buku
                                </button>

                            </div>

                        </div>

                    

                        </div>

                    </form>

                </div>

            </div>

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