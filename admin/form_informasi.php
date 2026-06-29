<?php
// admin/form_informasi.php

// Pastikan file ini dipanggil di dalam dashboard.php yang sudah memuat koneksi.php
if (!isset($koneksi)) {
    die("Akses langsung tidak diizinkan.");
}

// Prosedur Eksekusi Update saat Form Teks di-Submit
if (isset($_POST['update_konten'])) {
    foreach ($_POST['konten'] as $key_halaman => $isi_teks) {
        // Amankan input teks panjang dari SQL Injection
        $key_halaman = mysqli_real_escape_string($koneksi, $key_halaman);
        $isi_teks = mysqli_real_escape_string($koneksi, $isi_teks);

        // Update teks ke database
        mysqli_query($koneksi, "UPDATE tb_konten_deskripsi SET isi_teks = '$isi_teks' WHERE key_halaman = '$key_halaman'");
    }
    echo "<div class='alert alert-success alert-dismissible fade show' role='alert'>
            <i class='fas fa-check-circle me-2'></i>Narasi Teks & Informasi Halaman Berhasil Diperbarui!
            <button type='button' class='btn-close' data-bs-dismiss='alert' aria-label='Close'></button>
          </div>";
}

// Ambil data konten teks deskripsi terbaru dari database
$query_konten = mysqli_query($koneksi, "SELECT * FROM tb_konten_deskripsi");
$konten = [];
while ($row = mysqli_fetch_assoc($query_konten)) {
    $konten[$row['key_halaman']] = $row['isi_teks'];
}
?>

<div class="d-flex justify-content-between align-items-center mb-4 border-bottom pb-2">
    <h3 class="fw-bold text-dark text-uppercase mb-0" style="font-size: 1.3rem;">
        <i class="fas fa-info-circle text-primary me-2"></i>Edit Informasi & Narasi Website
    </h3>
    <span class="badge bg-primary text-uppercase py-2 px-3 small">Global CMS</span>
</div>

<p class="text-muted small">Halaman ini mengontrol teks dinamis yang tampil pada halaman Beranda serta sub-halaman Visi, Misi, dan Sejarah Desa Baosan Lor.</p>

<form action="" method="POST" class="mt-4">

    <div class="mb-4">
        <label class="form-label text-dark small fw-bold text-uppercase" style="letter-spacing: 0.5px;">
            <i class="fas fa-heading me-1 text-secondary"></i> Slogan Portal (Header Utama)
        </label>
        <input type="text" class="form-control font-monospace" name="konten[slogan_portal]"
            value="<?php echo htmlspecialchars($konten['slogan_portal']); ?>" required>
        <div class="form-text text-muted small">Teks subtitle kecil yang muncul di bawah nama desa pada header utama website.</div>
    </div>

    <hr class="my-4 border-secondary opacity-25">

    <div class="mb-4">
        <label class="form-label text-dark small fw-bold text-uppercase" style="letter-spacing: 0.5px;">
            <i class="fas fa-eye me-1 text-secondary"></i> Visi Desa
        </label>
        <textarea class="form-control" name="konten[visi_desa]" rows="3" required><?php echo htmlspecialchars($konten['visi_desa']); ?></textarea>
    </div>

    <div class="mb-4">
        <label class="form-label text-dark small fw-bold text-uppercase" style="letter-spacing: 0.5px;">
            <i class="fas fa-list-ol me-1 text-secondary"></i> Misi Desa
        </label>
        <textarea class="form-control" name="konten[misi_desa]" rows="5" required><?php echo htmlspecialchars($konten['misi_desa']); ?></textarea>
        <div class="form-text text-muted small">Gunakan penomoran manual (1, 2, 3) dan tekan Enter untuk baris baru agar tampilannya rapi.</div>
    </div>

    <hr class="my-4 border-secondary opacity-25">

    <!-- Input 4: Sejarah Singkat Desa (Untuk Beranda) -->
    <div class="mb-4">
        <label class="form-label text-dark small fw-bold text-uppercase" style="letter-spacing: 0.5px;">
            <i class="fas fa-history me-1 text-secondary"></i> Sejarah Singkat Desa (Tampil di Beranda)
        </label>
        <textarea class="form-control" name="konten[sejarah_singkat]" rows="4" required><?php echo htmlspecialchars($konten['sejarah_singkat']); ?></textarea>
        <div class="form-text text-muted small">Narasi ringkas yang akan muncul di section sejarah halaman utama (Beranda).</div>
    </div>

    <!-- Input 5: Sejarah Detail Desa (Untuk Halaman Profil) -->
    <div class="mb-4">
        <label class="form-label text-dark small fw-bold text-uppercase" style="letter-spacing: 0.5px;">
            <i class="fas fa-book-open me-1 text-secondary"></i> Sejarah Lengkap/Detail Desa (Tampil di Halaman Profil)
        </label>
        <textarea class="form-control" name="konten[sejarah_detail]" rows="8" required><?php echo htmlspecialchars($konten['sejarah_detail']); ?></textarea>
        <div class="form-text text-muted small">Narasi panjang dan lengkap mengenai asal-usul desa untuk halaman detail Sejarah & Visi Misi.</div>
    </div>

    <div class="mt-4 pt-3 border-top text-end">
        <button type="submit" name="update_konten" class="btn btn-primary fw-bold text-uppercase px-4 py-2 small" style="background-color: #1abc9c; border: none;">
            <i class="fas fa-save me-2"></i>Simpan Perubahan Teks
        </button>
    </div>
</form>