<?php
session_start();
include 'koneksi.php';
/** @var mysqli $koneksi */

$step = 1;
$username = "";
$pertanyaan = "";
$error_msg = "";
$success_msg = "";

// STEP 1: Cek Validasi Username
if (isset($_POST['cek_username'])) {
    $username = mysqli_real_escape_string($koneksi, $_POST['username']);
    $query = mysqli_query($koneksi, "SELECT * FROM tb_admin WHERE username='$username' LIMIT 1");
    
    if (mysqli_num_rows($query) === 1) {
        $row = mysqli_fetch_assoc($query);
        $_SESSION['reset_user'] = $row['username'];
        $pertanyaan = $row['pertanyaan_keamanan'];
        $step = 2; // Naikkan ke tahap verifikasi pertanyaan
    } else {
        $error_msg = "Username pengelola tidak ditemukan!";
    }
}

// STEP 2: Verifikasi Jawaban Kunci Keamanan
if (isset($_POST['verifikasi_jawaban'])) {
    $username = $_SESSION['reset_user'];
    $jawaban = strtolower(trim($_POST['jawaban_keamanan']));
    
    $query = mysqli_query($koneksi, "SELECT * FROM tb_admin WHERE username='$username' LIMIT 1");
    $row = mysqli_fetch_assoc($query);
    
    if ($jawaban === strtolower(trim($row['jawaban_keamanan']))) {
        $step = 3; // Lolos, berhak ganti password baru
    } else {
        $pertanyaan = $row['pertanyaan_keamanan'];
        $error_msg = "Jawaban keamanan salah! Gagal mencocokkan identitas.";
        $step = 2;
    }
}

// STEP 3: Simpan Sandi Baru ke Database
if (isset($_POST['simpan_sandi_baru'])) {
    $username = $_SESSION['reset_user'];
    $sandi_baru = $_POST['sandi_baru'];
    $konfirmasi = $_POST['konfirmasi_sandi'];
    
    if ($sandi_baru === $konfirmasi) {
        // Enkripsi Bcrypt aman sebelum dilempar ke server database
        $hash_baru = password_hash($sandi_baru, PASSWORD_BCRYPT);
        
        $update = mysqli_query($koneksi, "UPDATE tb_admin SET password='$hash_baru' WHERE username='$username'");
        if ($update) {
            unset($_SESSION['reset_user']);
            echo "<script>alert('Kata sandi berhasil diperbarui! Silakan login ulang.'); window.location='login.php';</script>";
            exit;
        } else {
            $error_msg = "Gagal memproses perubahan data ke database.";
            $step = 3;
        }
    } else {
        $error_msg = "Konfirmasi kata sandi tidak cocok!";
        $step = 3;
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no" />
    <title>Pemulihan Kata Sandi - Admin</title>
    <link href="https://fonts.googleapis.com/css?family=Montserrat:400,700" rel="stylesheet" type="text/css" />
    <link href="css/styles.css" rel="stylesheet" />
    <style>
        body { background-color: #212529; font-family: 'Montserrat', sans-serif; }
        .card-reset { margin-top: 8%; border: none; border-radius: 0.5rem; }
        .btn-warning { background-color: #ffc800; border-color: #ffc800; color: #212529; font-weight: 700; }
    </style>
</head>
<body>

    <div class="container">
        <div class="row justify-content-center">
            <div class="col-md-5">
                <div class="card card-reset shadow p-4 bg-white">
                    <div class="text-center mb-3">
                        <h4 class="fw-bold text-uppercase text-dark mb-1" style="font-size: 1.2rem;"><i class="fas fa-key text-danger me-1"></i> Reset Kata Sandi</h4>
                        <span class="text-muted small">Tahap Ke-<?php echo $step; ?> dari 3 Langkah</span>
                    </div>

                    <?php if ($error_msg != "") : ?>
                        <div class="alert alert-danger text-center small py-2"><?php echo $error_msg; ?></div>
                    <?php endif; ?>

                    <!-- FORM TAHAP 1: INPUT USERNAME -->
                    <?php if ($step === 1) : ?>
                        <form method="POST">
                            <div class="mb-3">
                                <label class="form-label small fw-bold text-muted text-uppercase">Masukkan Username Akun</label>
                                <input type="text" class="form-control" name="username" placeholder="Ketik username admin..." required>
                            </div>
                            <button type="submit" name="cek_username" class="btn btn-warning btn-sm w-100 text-uppercase fw-bold">Cari Akun</button>
                        </form>
                    
                    <!-- FORM TAHAP 2: JAWAB PERTANYAAN -->
                    <?php elseif ($step === 2) : ?>
                        <form method="POST">
                            <div class="mb-3 bg-light p-3 border rounded small text-secondary">
                                <i class="fas fa-question-circle text-primary me-1"></i> <strong>Pertanyaan Keamanan:</strong><br>
                                <span class="italic text-dark fw-bold">"<?php echo htmlspecialchars($pertanyaan); ?>?"</span>
                            </div>
                            <div class="mb-3">
                                <label class="form-label small fw-bold text-muted text-uppercase">Jawaban Anda</label>
                                <input type="text" class="form-control form-control-sm" name="jawaban_keamanan" placeholder="Jawaban rahasia..." required autocomplete="off">
                            </div>
                            <button type="submit" name="verifikasi_jawaban" class="btn btn-warning btn-sm w-100 text-uppercase fw-bold">Verifikasi Identitas</button>
                        </form>

                    <!-- FORM TAHAP 3: ENTRY KATA SANDI BARU -->
                    <?php elseif ($step === 3) : ?>
                        <form method="POST">
                            <div class="mb-3">
                                <label class="form-label small fw-bold text-muted text-uppercase">Kata Sandi Baru</label>
                                <input type="password" class="form-control form-control-sm" name="sandi_baru" minlength="5" placeholder="Minimal 5 karakter..." required>
                            </div>
                            <div class="mb-3">
                                <label class="form-label small fw-bold text-muted text-uppercase">Konfirmasi Kata Sandi Baru</label>
                                <input type="password" class="form-control form-control-sm" name="konfirmasi_sandi" placeholder="Ulangi kata sandi baru..." required>
                            </div>
                            <button type="submit" name="simpan_sandi_baru" class="btn btn-success btn-sm w-100 text-uppercase fw-bold">Perbarui Sandi Sekarang</button>
                        </form>
                    <?php endif; ?>

                    <div class="text-center mt-3 pt-2 border-top">
                        <a href="login.php" class="small text-muted text-decoration-none"><i class="fas fa-arrow-left"></i> Kembali ke Form Login</a>
                    </div>
                </div>
            </div>
        </div>
    </div>

</body>
</html>