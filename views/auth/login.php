<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login Perpustakaan</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body class="bg-primary">

<div class="container">

    <div class="row vh-100 justify-content-center align-items-center">

        <div class="col-md-4">

            <div class="card shadow-lg">

                <div class="card-body">

                    <h2 class="text-center mb-4">
                        📚 Login
                    </h2>

                    <?php
                    if(isset($_GET['success'])){
                        echo "<div class='alert alert-success'>Register berhasil! Silakan login.</div>";
                    }
                    ?>

                    <form action="../../controllers/AuthController.php?action=login" method="POST">

                        <div class="mb-3">

                            <label>Username</label>

                            <input
                                type="text"
                                name="username"
                                class="form-control"
                                placeholder="Masukkan Username"
                                required>

                        </div>

                        <div class="mb-3">

                            <label>Password</label>

                            <input
                                type="password"
                                name="password"
                                class="form-control"
                                placeholder="Masukkan Password"
                                required>

                        </div>

                        <button
                            type="submit"
                            class="btn btn-primary w-100">

                            Login

                        </button>

                    </form>

                    <hr>

                    <p class="text-center">

                        Belum punya akun?

                        <a href="register.php">

                            Register

                        </a>

                    </p>

                </div>

            </div>

        </div>

    </div>

</div>

<footer class="text-center mt-5 mb-3 text-muted">
    <hr>
    <small>
        © 2026 Perpustakaan Digital
        <br>
        Dibuat oleh Alvito Alfath - 251011701182
    </small>
</footer>

</body>
</html>