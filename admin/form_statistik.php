<?php
// admin/form_statistik.php

// Pastikan file ini dipanggil di dalam dashboard.php yang sudah memuat koneksi.php
if (!isset($koneksi)) {
    die("Akses langsung tidak diizinkan.");
}

// Prosedur Eksekusi Update saat Form di-Submit
if (isset($_POST['update_statistik'])) {
    foreach ($_POST['stat'] as $nama_aset => $jumlah_nilai) {
        // Amankan input data dari karakter aneh/SQL Injection
        $nama_aset = mysqli_real_escape_string($koneksi, $nama_aset);
        $jumlah_nilai = (int)$jumlah_nilai;

        // Update nilai ke database
        mysqli_query($koneksi, "UPDATE tb_statistik_desa SET jumlah_nilai = $jumlah_nilai WHERE nama_aset = '$nama_aset'");
    }
    echo "<div class='alert alert-success alert-dismissible fade show' role='alert'>
            <i class='fas fa-check-circle me-2'></i>Data Angka Statistik Berhasil Diperbarui secara Global!
            <button type='button' class='btn-close' data-bs-dismiss='alert' aria-label='Close'></button>
          </div>";
}

// Ambil data statistik terbaru dari database untuk ditampilkan di form
$query_stat = mysqli_query($koneksi, "SELECT * FROM tb_statistik_desa");
$statistik = [];
while ($row = mysqli_fetch_assoc($query_stat)) {
    $statistik[$row['nama_aset']] = $row['jumlah_nilai'];
}
?>

<div class="d-flex justify-content-between align-items-center mb-4 border-bottom pb-2">
    <h3 class="fw-bold text-dark text-uppercase mb-0" style="font-size: 1.3rem;">
        <i class="fas fa-chart-bar text-success me-2"></i>Edit Angka Statistik & Sarana
    </h3>
    <span class="badge bg-secondary text-uppercase py-2 px-3 small">Global CMS</span>
</div>

<p class="text-muted small">Silakan ubah angka-angka inventaris di bawah ini. Perubahan akan langsung merefleksikan data di halaman beranda dan seluruh sub-halaman website desa.</p>

<form action="" method="POST" class="mt-4">

    <h5 class="fw-bold text-secondary text-uppercase mb-3" style="font-size: 0.9rem; letter-spacing: 0.5px;">
        <i class="fas fa-map-marked-alt me-1"></i> 1. Cakupan Wilayah & Teritorial
    </h5>
    <div class="row g-3 mb-4">
        <div class="col-md-3 col-sm-6">
            <label class="form-label text-muted small fw-bold">Luas Wilayah (Ha)</label>
            <input type="number" class="form-control" name="stat[luas_wilayah]" value="<?php echo $statistik['luas_wilayah']; ?>" required>
        </div>
        <div class="col-md-3 col-sm-6">
            <label class="form-label text-muted small fw-bold">Jumlah Dusun</label>
            <input type="number" class="form-control" name="stat[jumlah_dusun]" value="<?php echo $statistik['jumlah_dusun']; ?>" required>
        </div>
        <div class="col-md-3 col-sm-6">
            <label class="form-label text-muted small fw-bold">Jumlah RW</label>
            <input type="number" class="form-control" name="stat[jumlah_rw]" value="<?php echo $statistik['jumlah_rw']; ?>" required>
        </div>
        <div class="col-md-3 col-sm-6">
            <label class="form-label text-muted small fw-bold">Jumlah RT</label>
            <input type="number" class="form-control" name="stat[jumlah_rt]" value="<?php echo $statistik['jumlah_rt']; ?>" required>
        </div>
    </div>

    <h5 class="fw-bold text-secondary text-uppercase mb-3" style="font-size: 0.9rem; letter-spacing: 0.5px;">
        <i class="fas fa-graduation-cap me-1"></i> 2. Prasarana Pendidikan
    </h5>
    <div class="row g-3 mb-4">
        <div class="col-md-2 col-sm-4">
            <label class="form-label text-muted small fw-bold">Gedung TK/PAUD</label>
            <input type="number" class="form-control" name="stat[gedung_tk]" value="<?php echo $statistik['gedung_tk']; ?>" required>
        </div>
        <div class="col-md-2 col-sm-4">
            <label class="form-label text-muted small fw-bold">Gedung SD/MI</label>
            <input type="number" class="form-control" name="stat[gedung_sd]" value="<?php echo $statistik['gedung_sd']; ?>" required>
        </div>
        <div class="col-md-3 col-sm-4">
            <label class="form-label text-muted small fw-bold">Gedung SMP/MTs</label>
            <input type="number" class="form-control" name="stat[gedung_smp]" value="<?php echo $statistik['gedung_smp']; ?>" required>
        </div>
        <div class="col-md-3 col-sm-6">
            <label class="form-label text-muted small fw-bold">Gedung SMA/SMK</label>
            <input type="number" class="form-control" name="stat[gedung_sma]" value="<?php echo $statistik['gedung_sma']; ?>" required>
        </div>
        <div class="col-md-2 col-sm-6">
            <label class="form-label text-muted small fw-bold">Unit TPA/TPQ</label>
            <input type="number" class="form-control" name="stat[tpa_tpq]" value="<?php echo $statistik['tpa_tpq']; ?>" required>
        </div>
    </div>

    <h5 class="fw-bold text-secondary text-uppercase mb-3" style="font-size: 0.9rem; letter-spacing: 0.5px;">
        <i class="fas fa-heartbeat me-1"></i> 3. Fasilitas Kesehatan & Publik
    </h5>
    <div class="row g-3 mb-4">
        <div class="col-md-3 col-sm-6">
            <label class="form-label text-muted small fw-bold">Posyandu</label>
            <input type="number" class="form-control" name="stat[posyandu]" value="<?php echo $statistik['posyandu']; ?>" required>
        </div>
        <div class="col-md-3 col-sm-6">
            <label class="form-label text-muted small fw-bold">Polindes</label>
            <input type="number" class="form-control" name="stat[polindes]" value="<?php echo $statistik['polindes']; ?>" required>
        </div>
        <div class="col-md-3 col-sm-6">
            <label class="form-label text-muted small fw-bold">Tempat Ibadah</label>
            <input type="number" class="form-control" name="stat[tempat_ibadah]" value="<?php echo $statistik['tempat_ibadah']; ?>" required>
        </div>
        <div class="col-md-3 col-sm-6">
            <label class="form-label text-muted small fw-bold">Lapangan Olahraga</label>
            <input type="number" class="form-control" name="stat[lapangan_olahraga]" value="<?php echo $statistik['lapangan_olahraga']; ?>" required>
        </div>
    </div>

    <h5 class="fw-bold text-secondary text-uppercase mb-3" style="font-size: 0.9rem; letter-spacing: 0.5px;">
        <i class="fas fa-users me-1"></i> 4. Kependudukan & Demografi
    </h5>
    <div class="row g-3 mb-4">
        <div class="col-md-6">
            <label class="form-label text-muted small fw-bold">Total Jumlah Penduduk (Jiwa)</label>
            <input type="number" class="form-control" name="stat[jumlah_penduduk]" value="<?php echo $statistik['jumlah_penduduk']; ?>" required>
            <div class="form-text text-muted small">Contoh pengisian: 7859 (ditulis tanpa tanda titik).</div>
        </div>
        <div class="col-md-6">
            <label class="form-label text-muted small fw-bold">Total Kepala Keluarga (KK)</label>
            <input type="number" class="form-control" name="stat[jumlah_kk]" value="<?php echo $statistik['jumlah_kk']; ?>" required>
            <div class="form-text text-muted small">Contoh pengisian: 2565 (ditulis tanpa tanda titik).</div>
        </div>
    </div>

    <div class="mt-4 pt-3 border-top text-end">
        <button type="submit" name="update_statistik" class="btn btn-success fw-bold text-uppercase px-4 py-2 small">
            <i class="fas fa-save me-2"></i>Simpan Perubahan Angka
        </button>
    </div>
</form>