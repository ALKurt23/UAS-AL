<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Register - Perpustakaan</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body class="bg-light">

<div class="container">

    <div class="row justify-content-center align-items-center vh-100">

        <div class="col-md-5">

            <div class="card shadow">

                <div class="card-header text-center bg-primary text-white">

                    <h3>📚 Register Perpustakaan</h3>

                </div>

                <div class="card-body">

                    <form action="../../controllers/AuthController.php?action=register" method="POST">

                        <div class="mb-3">

                            <label>Username</label>

                            <input
                                type="text"
                                name="username"
                                class="form-control"
                                required>

                        </div>

                        <div class="mb-3">

                            <label>Password</label>

                            <input
                                type="password"
                                name="password"
                                class="form-control"
                                required>

                        </div>

                        <button
                            class="btn btn-primary w-100"
                            type="submit">

                            Daftar

                        </button>

                    </form>

                    <hr>

                    <p class="text-center">

                        Sudah punya akun?

                        <a href="login.php">

                            Login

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