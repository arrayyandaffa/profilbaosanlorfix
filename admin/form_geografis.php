<?php
// admin/form_geografis.php
if (!isset($koneksi)) { die("Akses langsung tidak diizinkan."); }

if (isset($_POST['update_geografis'])) {
    $jarak = (int)$_POST['jarak_kecamatan'];
    $utara = mysqli_real_escape_string($koneksi, $_POST['batas_utara']);
    $timur = mysqli_real_escape_string($koneksi, $_POST['batas_timur']);
    $selatan = mysqli_real_escape_string($koneksi, $_POST['batas_selatan']);
    $barat = mysqli_real_escape_string($koneksi, $_POST['batas_barat']);

    mysqli_query($koneksi, "UPDATE tb_geografis SET jarak_kecamatan = $jarak, batas_utara = '$utara', batas_timur = '$timur', batas_selatan = '$selatan', batas_barat = '$barat' WHERE id_geo = 1");
    echo "<div class='alert alert-success small'>Batas wilayah geografis berhasil diperbarui!</div>";
}

$q_geo = mysqli_query($koneksi, "SELECT * FROM tb_geografis LIMIT 1");
$geo = mysqli_fetch_assoc($q_geo);
?>

<div class="d-flex justify-content-between align-items-center mb-4 border-bottom pb-2">
    <h3 class="fw-bold text-dark text-uppercase mb-0" style="font-size: 1.3rem;"><i class="fas fa-map-marked-alt text-info me-2"></i>Edit Batas Geografis Desa</h3>
</div>

<form action="" method="POST">
    <div class="mb-3">
        <label class="form-label small fw-bold text-muted">Jarak ke Pusat Kecamatan (Km)</label>
        <input type="number" class="form-control" name="jarak_kecamatan" value="<?php echo (int)$geo['jarak_kecamatan']; ?>" required>
    </div>
    <div class="mb-3">
        <label class="form-label small fw-bold text-muted">Batas Utara</label>
        <input type="text" class="form-control" name="batas_utara" value="<?php echo htmlspecialchars($geo['batas_utara']); ?>" required>
    </div>
    <div class="mb-3">
        <label class="form-label small fw-bold text-muted">Batas Timur</label>
        <input type="text" class="form-control" name="batas_timur" value="<?php echo htmlspecialchars($geo['batas_timur']); ?>" required>
    </div>
    <div class="mb-3">
        <label class="form-label small fw-bold text-muted">Batas Selatan</label>
        <input type="text" class="form-control" name="batas_selatan" value="<?php echo htmlspecialchars($geo['batas_selatan']); ?>" required>
    </div>
    <div class="mb-3">
        <label class="form-label small fw-bold text-muted">Batas Barat</label>
        <input type="text" class="form-control" name="batas_barat" value="<?php echo htmlspecialchars($geo['batas_barat']); ?>" required>
    </div>
    <button type="submit" name="update_geografis" class="btn btn-sm btn-info text-white fw-bold text-uppercase px-3"><i class="fas fa-save me-1"></i> Simpan Batas Wilayah</button>
</form>