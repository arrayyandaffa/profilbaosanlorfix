<?php
session_start();

// Jika admin sudah login sebelumnya, langsung lempar ke dashboard
if (isset($_SESSION['login'])) {
    header("Location: dashboard.php");
    exit;
}

include 'koneksi.php';
/** @var mysqli $koneksi */

if (isset($_POST['login'])) {
    // Escape string untuk menangkis injeksi SQL berbahaya
    $username = mysqli_real_escape_string($koneksi, $_POST['username']);
    $password = $_POST['password'];

    // Cari kecocokan data user di database
    $query = mysqli_query($koneksi, "SELECT * FROM tb_admin WHERE username = '$username' LIMIT 1");
    
    if (mysqli_num_rows($query) === 1) {
        $row = mysqli_fetch_assoc($query);
        
        // Verifikasi sandi terenkripsi hash riil di database
        if (password_verify($password, $row['password'])) {
            // Set session login sukses
            $_SESSION['login'] = true;
            $_SESSION['user']  = $row['username'];
            $_SESSION['id_admin'] = $row['id_admin'];
            
            header("Location: dashboard.php");
            exit;
        }
    }
    
    // Jika tidak lolos verifikasi, lempar status error
    $error = true;
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no" />
    <title>Login Admin - Desa Baosan Lor</title>
    <link href="https://fonts.googleapis.com/css?family=Montserrat:400,700" rel="stylesheet" type="text/css" />
    <link href="css/styles.css" rel="stylesheet" />
    <style>
        body { background-color: #212529; font-family: 'Montserrat', sans-serif; }
        .card-login { margin-top: 8%; border: none; border-radius: 0.5rem; }
        .btn-primary { background-color: #ffc800; border-color: #ffc800; color: #212529; font-weight: 700; }
        .btn-primary:hover { background-color: #d9aa00; border-color: #d9aa00; color: #212529; }
    </style>
</head>
<body>

    <div class="container">
        <div class="row justify-content-center">
            <div class="col-md-5">
                <div class="card card-login shadow p-4 p-md-5 bg-white">
                    <div class="text-center mb-4">
                        <h3 class="fw-bold text-uppercase text-dark mb-1" style="font-size: 1.4rem;">Login Admin</h3>
                        <span class="badge bg-dark text-warning text-uppercase py-1 px-2">CMS Portal Desa</span>
                    </div>

                    <?php if (isset($error)) : ?>
                        <div class="alert alert-danger text-center small py-2" role="alert">
                            Username atau Password salah!
                        </div>
                    <?php endif; ?>

                    <form action="" method="POST">
                        <div class="mb-3">
                            <label for="username" class="form-label small fw-bold text-uppercase text-muted">Username</label>
                            <input type="text" class="form-control" id="username" name="username" placeholder="Username database..." required />
                        </div>
                        <div class="mb-3">
                            <label for="password" class="form-label small fw-bold text-uppercase text-muted">Password</label>
                            <input type="password" class="form-control" id="password" name="password" placeholder="Password database..." required />
                        </div>
                        
                        <!-- UI/UX PINTASAN LUPA SANDI -->
                        <div class="mb-4 text-end">
                            <a href="lupa_sandi.php" class="text-decoration-none text-danger fw-bold small">Lupa Kata Sandi?</a>
                        </div>

                        <div class="d-grid gap-2">
                            <button type="submit" name="login" class="btn btn-primary text-uppercase py-2">Masuk</button>
                            <a href="index.php" class="btn btn-light btn-sm text-uppercase text-muted mt-2">Kembali ke Beranda</a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

</body>
</html>