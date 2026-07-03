<?php

session_start();

require_once "../models/Book.php";

$book = new Book();

if (!isset($_SESSION['login'])) {
    header("Location: ../views/auth/login.php");
    exit;
}

if (isset($_GET['action'])) {

    switch ($_GET['action']) {

        // ================= TAMBAH BUKU =================
        case 'create':

    $judul = trim($_POST['judul']);
    $penulis = trim($_POST['penulis']);
    $penerbit = trim($_POST['penerbit']);
    $tahun = trim($_POST['tahun']);

    // Validasi
    if (empty($judul) || empty($penulis) || empty($penerbit) || empty($tahun)) {
        die("Semua data wajib diisi!");
    }

    if (!is_numeric($tahun)) {
        die("Tahun harus berupa angka!");
    }

    // Upload Cover
    $cover = "";

    if (isset($_FILES['cover']) && $_FILES['cover']['error'] == 0) {

        // Validasi ekstensi
        $allowed = ['jpg', 'jpeg', 'png'];
        $ext = strtolower(pathinfo($_FILES['cover']['name'], PATHINFO_EXTENSION));

        if (!in_array($ext, $allowed)) {
            die("Format cover harus JPG, JPEG atau PNG!");
        }

        // Validasi ukuran maksimal 2MB
        if ($_FILES['cover']['size'] > 2 * 1024 * 1024) {
            die("Ukuran cover maksimal 2 MB!");
        }

        $cover = time() . "_" . basename($_FILES['cover']['name']);

        move_uploaded_file(
            $_FILES['cover']['tmp_name'],
            "../uploads/" . $cover
        );
    }

    if ($book->create($judul, $penulis, $penerbit, $tahun, $cover)) {
        header("Location: ../views/books/index.php");
        exit;
    } else {
        die("Gagal menambah data!");
    }

    break;

        // ================= UPDATE BUKU =================
        case 'update':

            $id = $_POST['id'];
            $judul = $_POST['judul'];
            $penulis = $_POST['penulis'];
            $penerbit = $_POST['penerbit'];
            $tahun = $_POST['tahun'];

            if ($book->update($id, $judul, $penulis, $penerbit, $tahun)) {
                header("Location: ../views/books/index.php");
                exit;
            } else {
                die("Gagal update data!");
            }

            break;

        // ================= HAPUS BUKU =================
        case 'delete':

            $id = $_GET['id'];

            if ($book->delete($id)) {
                header("Location: ../views/books/index.php");
                exit;
            } else {
                die("Gagal menghapus data!");
            }

            break;

        default:
            header("Location: ../views/books/index.php");
            exit;
    }
}