<?php
// admin/crud_lembaga.php
if (!isset($koneksi)) { die("Akses langsung tidak diizinkan."); }

// A. Tambah Anggota Lembaga
if (isset($_POST['tambah_pengurus'])) {
    $kode = mysqli_real_escape_string($koneksi, $_POST['kode_lembaga']);
    $nama = mysqli_real_escape_string($koneksi, $_POST['nama_pengurus']);
    $jabatan = mysqli_real_escape_string($koneksi, $_POST['jabatan']);
    
    $q_u = mysqli_query($koneksi, "SELECT MAX(no_urut) as max_u FROM tb_pengurus_lembaga WHERE kode_lembaga='$kode'");
    $r_u = mysqli_fetch_assoc($q_u);
    $no_urut = $r_u['max_u'] + 1;

    mysqli_query($koneksi, "INSERT INTO tb_pengurus_lembaga (kode_lembaga, no_urut, nama_pengurus, jabatan) VALUES ('$kode', $no_urut, '$nama', '$jabatan')");
    echo "<div class='alert alert-success small'>Anggota baru berhasil dimasukkan!</div>";
}

// B. Edit Anggota
if (isset($_POST['edit_pengurus'])) {
    $id = (int)$_POST['id_pengurus'];
    $nama = mysqli_real_escape_string($koneksi, $_POST['nama_pengurus']);
    $jabatan = mysqli_real_escape_string($koneksi, $_POST['jabatan']);

    mysqli_query($koneksi, "UPDATE tb_pengurus_lembaga SET nama_pengurus='$nama', jabatan='$jabatan' WHERE id_pengurus=$id");
    echo "<div class='alert alert-success small'>Data pengurus diperbarui!</div>";
}

// C. Hapus Anggota
if (isset($_GET['action']) && $_GET['action'] == 'del_p') {
    $id_del = (int)$_GET['id'];
    mysqli_query($koneksi, "DELETE FROM tb_pengurus_lembaga WHERE id_pengurus=$id_del");
    echo "<div class='alert alert-danger small'>Anggota berhasil dihapus.</div>";
}

// Ambil list lembaga untuk dropdown filter
$lembagas = mysqli_query($koneksi, "SELECT * FROM tb_lembaga");
$filter = isset($_GET['filter']) ? mysqli_real_escape_string($koneksi, $_GET['filter']) : 'bpd';
$list_pengurus = mysqli_query($koneksi, "SELECT * FROM tb_pengurus_lembaga WHERE kode_lembaga='$filter' ORDER BY no_urut ASC");
?>

<div class="d-flex justify-content-between align-items-center mb-4 border-bottom pb-2">
    <h3 class="fw-bold text-dark text-uppercase mb-0" style="font-size: 1.3rem;"><i class="fas fa-sitemap text-indigo me-2"></i>Kelola Personel Lembaga Desa</h3>
    <button class="btn btn-sm btn-success fw-bold" data-bs-toggle="modal" data-bs-target="#modalAdd"><i class="fas fa-plus me-1"></i> Tambah Pengurus</button>
</div>

<!-- Form Filter Lembaga -->
<form method="GET" action="dashboard.php" class="row g-2 mb-3">
    <input type="hidden" name="page" value="lembaga">
    <div class="col-md-4 col-8">
        <select name="filter" class="form-select form-select-sm" onchange="this.form.submit()">
            <?php mysqli_data_seek($lembagas, 0); while($l = mysqli_fetch_assoc($lembagas)): ?>
                <option value="<?php echo $l['kode_lembaga']; ?>" <?php echo ($filter == $l['kode_lembaga']) ? 'selected' : ''; ?>><?php echo $l['nama_lembaga']; ?></option>
            <?php endwhile; ?>
        </select>
    </div>
</form>

<div class="table-responsive">
    <table class="table table-bordered table-striped align-middle small bg-white">
        <thead class="table-dark text-uppercase" style="font-size: 11px;">
            <tr><th>No</th><th>Nama Pengurus</th><th>Jabatan</th><th style="width: 15%;">Aksi</th></tr>
        </thead>
        <tbody>
            <?php $n=1; while($r = mysqli_fetch_assoc($list_pengurus)): ?>
                <tr>
                    <td><?php echo $n++; ?></td>
                    <td class="fw-bold text-dark"><?php echo htmlspecialchars($r['nama_pengurus']); ?></td>
                    <td><?php echo htmlspecialchars($r['jabatan']); ?></td>
                    <td>
                        <button class="btn btn-sm btn-warning p-1 px-2" data-bs-toggle="modal" data-bs-target="#editModal<?php echo $r['id_pengurus']; ?>"><i class="fas fa-edit"></i></button>
                        <a href="dashboard.php?page=lembaga&filter=<?php echo $filter; ?>&action=del_p&id=<?php echo $r['id_pengurus']; ?>" class="btn btn-sm btn-danger p-1 px-2" onclick="return confirm('Hapus?')"><i class="fas fa-trash"></i></a>
                    </td>
                </tr>

                <!-- MODAL EDIT -->
                <div class="modal fade" id="editModal<?php echo $r['id_pengurus']; ?>" tabindex="-1" aria-hidden="true">
                    <div class="modal-dialog"><div class="modal-content"><form method="POST">
                        <div class="modal-body text-start">
                            <input type="hidden" name="id_pengurus" value="<?php echo $r['id_pengurus']; ?>">
                            <div class="mb-3"><label class="form-label small fw-bold">Nama Lengkap</label><input type="text" class="form-control" name="nama_pengurus" value="<?php echo htmlspecialchars($r['nama_pengurus']); ?>" required></div>
                            <div class="mb-3"><label class="form-label small fw-bold">Jabatan</label><input type="text" class="form-control" name="jabatan" value="<?php echo htmlspecialchars($r['jabatan']); ?>" required></div>
                        </div>
                        <div class="modal-footer"><button type="submit" name="edit_pengurus" class="btn btn-sm btn-success">Simpan</button></div>
                    </form></div></div>
                </div>
            <?php endwhile; ?>
        </tbody>
    </table>
</div>

<!-- MODAL ADD -->
<div class="modal fade" id="modalAdd" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog"><div class="modal-content"><form method="POST">
        <div class="modal-body text-start">
            <div class="mb-3"><label class="form-label small fw-bold">Pilih Lembaga</label>
                <select name="kode_lembaga" class="form-select">
                    <?php mysqli_data_seek($lembagas, 0); while($l = mysqli_fetch_assoc($lembagas)): ?>
                        <option value="<?php echo $l['kode_lembaga']; ?>" <?php echo ($filter == $l['kode_lembaga']) ? 'selected' : ''; ?>><?php echo $l['nama_lembaga']; ?></option>
                    <?php endwhile; ?>
                </select>
            </div>
            <div class="mb-3"><label class="form-label small fw-bold">Nama Lengkap</label><input type="text" class="form-control" name="nama_pengurus" required></div>
            <div class="mb-3"><label class="form-label small fw-bold">Jabatan</label><input type="text" class="form-control" name="jabatan" required></div>
        </div>
        <div class="modal-footer"><button type="submit" name="tambah_pengurus" class="btn btn-sm btn-primary">Tambah</button></div>
    </form></div></div>
</div>