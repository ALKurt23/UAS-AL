<?php

session_start();

require_once "../models/User.php";

$user = new User();

if (isset($_GET['action'])) {

    switch ($_GET['action']) {

        case 'register':

            $username = trim($_POST['username']);
            $password = trim($_POST['password']);

            if (empty($username) || empty($password)) {
                die("Username dan Password wajib diisi!");
            }

            if ($user->getUserByUsername($username)) {
                die("Username sudah digunakan!");
            }

            if ($user->register($username, $password)) {
                header("Location: ../views/auth/login.php?success=1");
                exit;
            } else {
                die("Register gagal!");
            }

            break;

        case 'login':

            $username = trim($_POST['username']);
            $password = trim($_POST['password']);

            $data = $user->getUserByUsername($username);

            if ($data && password_verify($password, $data['password'])) {

                $_SESSION['login'] = true;
                $_SESSION['username'] = $data['username'];

                header("Location: ../index.php");
                exit;

            } else {

                die("Username atau Password salah!");

            }

            break;

        case 'logout':

            session_destroy();

            header("Location: ../views/auth/login.php");
            exit;

            break;
    }
}