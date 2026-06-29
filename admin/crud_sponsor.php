<?php
// admin/crud_sponsor.php
if (!isset($koneksi)) { die("Akses langsung tidak diizinkan."); }

// 1. Aksi Tambah Sponsor
if (isset($_POST['add_sponsor'])) {
    $nama = mysqli_real_escape_string($koneksi, $_POST['nama_sponsor']);
    $link = mysqli_real_escape_string($koneksi, $_POST['link_url']);
    $expired = mysqli_real_escape_string($koneksi, $_POST['berakhir_pada']);
    
    $logo_name = "default_brand.png";
    if ($_FILES['logo']['error'] === 0) {
        $ext = pathinfo($_FILES['logo']['name'], PATHINFO_EXTENSION);
        $logo_name = time() . '_' . uniqid() . '.' . $ext;
        move_uploaded_file($_FILES['logo']['tmp_name'], 'assets/img/logos/' . $logo_name);
    }

    mysqli_query($koneksi, "INSERT INTO tb_sponsor (nama_sponsor, logo, link_url, berakhir_pada) VALUES ('$nama', '$logo_name', '$link', '$expired')");
    echo "<div class='alert alert-success small'>Sponsor baru berhasil ditambahkan!</div>";
}

// 2. Aksi Hapus Sponsor
if (isset($_GET['action']) && $_GET['action'] == 'del_sp') {
    $id = (int)$_GET['id'];
    $r = mysqli_fetch_assoc(mysqli_query($koneksi, "SELECT logo FROM tb_sponsor WHERE id_sponsor=$id"));
    if ($r && $r['logo'] != 'default_brand.png' && file_exists('assets/img/logos/' . $r['logo'])) {
        unlink('assets/img/logos/' . $r['logo']);
    }
    mysqli_query($koneksi, "DELETE FROM tb_sponsor WHERE id_sponsor=$id");
    echo "<div class='alert alert-danger small'>Sponsor berhasil dihapus dari sistem.</div>";
}

$sponsors = mysqli_query($koneksi, "SELECT *, (berakhir_pada >= CURDATE()) AS is_active FROM tb_sponsor ORDER BY id_sponsor DESC");
?>

<div class="d-flex justify-content-between align-items-center mb-4 border-bottom pb-2">
    <h3 class="fw-bold text-dark text-uppercase mb-0" style="font-size: 1.3rem;"><i class="fas fa-handshake text-success me-2"></i>Kemitraan & Sponsor</h3>
    <button class="btn btn-sm btn-success fw-bold" data-bs-toggle="modal" data-bs-target="#modalSponsor"><i class="fas fa-plus me-1"></i> Tambah Mitra</button>
</div>

<div class="table-responsive">
    <table class="table table-bordered table-striped align-middle bg-white small">
        <thead class="table-dark text-uppercase" style="font-size: 11px;">
            <tr>
                <th>Logo</th><th>Nama Mitra</th><th>Link Web</th><th>Batas Kontrak</th><th>Status</th><th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            <?php while($r = mysqli_fetch_assoc($sponsors)): ?>
                <tr>
                    <td class="text-center"><img src="assets/img/logos/<?php echo $r['logo']; ?>" style="max-height: 40px; max-width: 100px;"></td>
                    <td class="fw-bold text-dark"><?php echo htmlspecialchars($r['nama_sponsor']); ?></td>
                    <td><small class="text-muted"><?php echo htmlspecialchars($r['link_url']); ?></small></td>
                    <td><?php echo date('d M Y', strtotime($r['berakhir_pada'])); ?></td>
                    <td>
                        <?php echo $r['is_active'] ? '<span class="badge bg-success">AKTIF</span>' : '<span class="badge bg-danger">KEDALUWARSA</span>'; ?>
                    </td>
                    <td>
                        <a href="dashboard.php?page=sponsor&action=del_sp&id=<?php echo $r['id_sponsor']; ?>" class="btn btn-sm btn-danger p-1 px-2" onclick="return confirm('Hapus sponsor ini?')"><i class="fas fa-trash"></i></a>
                    </td>
                </tr>
            <?php endwhile; ?>
        </tbody>
    </table>
</div>

<div class="modal fade" id="modalSponsor" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog"><div class="modal-content"><form method="POST" enctype="multipart/form-data">
        <div class="modal-body text-start">
            <div class="mb-3"><label class="form-label small fw-bold">Nama Sponsor / Perusahaan</label><input type="text" class="form-control form-control-sm" name="nama_sponsor" required></div>
            <div class="mb-3"><label class="form-label small fw-bold">Link URL Tujuan (Gunakan http:// atau #!)</label><input type="text" class="form-control form-control-sm" name="link_url" value="#!" required></div>
            <div class="mb-3"><label class="form-label small fw-bold">Tanggal Berakhir Kontrak</label><input type="date" class="form-control form-control-sm" name="berakhir_pada" value="<?php echo date('Y-m-d', strtotime('+2 month')); ?>" required></div>
            <div class="mb-3"><label class="form-label small fw-bold">File Gambar Logo Mitra</label><input type="file" class="form-control form-control-sm" name="logo" accept="image/*" required></div>
        </div>
        <div class="modal-footer"><button type="submit" name="add_sponsor" class="btn btn-sm btn-success">Daftarkan Sponsor</button></div>
    </form></div></div>
</div>