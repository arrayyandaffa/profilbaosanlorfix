<?php
// admin/crud_aparatur.php

if (!isset($koneksi)) {
    die("Akses langsung tidak diizinkan.");
}

// ==========================================
// 1. PROSES AKSI (TAMBAH, EDIT, HAPUS)
// ==========================================

// A. Tambah Aparatur Baru
if (isset($_POST['tambah_aparatur'])) {
    $nama = mysqli_real_escape_string($koneksi, $_POST['nama']);
    $jabatan = mysqli_real_escape_string($koneksi, $_POST['jabatan']);
    $kategori = mysqli_real_escape_string($koneksi, $_POST['kategori']);
    
    // Ambil nomor urut tertinggi agar otomatis berlanjut
    $q_urut = mysqli_query($koneksi, "SELECT MAX(no_urut) as max_urut FROM tb_aparatur");
    $r_urut = mysqli_fetch_assoc($q_urut);
    $no_urut = $r_urut['max_urut'] + 1;

    $query = "INSERT INTO tb_aparatur (no_urut, nama, jabatan, kategori) VALUES ($no_urut, '$nama', '$jabatan', '$kategori')";
    if (mysqli_query($koneksi, $query)) {
        echo "<div class='alert alert-success small'>Aparatur baru berhasil ditambahkan!</div>";
    }
}

// B. Edit Nama & Jabatan Aparatur
if (isset($_POST['edit_aparatur'])) {
    $id_aparatur = (int)$_POST['id_aparatur'];
    $nama = mysqli_real_escape_string($koneksi, $_POST['nama']);
    $jabatan = mysqli_real_escape_string($koneksi, $_POST['jabatan']);
    $kategori = mysqli_real_escape_string($koneksi, $_POST['kategori']);

    $query = "UPDATE tb_aparatur SET nama = '$nama', jabatan = '$jabatan', kategori = '$kategori' WHERE id_aparatur = $id_aparatur";
    if (mysqli_query($koneksi, $query)) {
        echo "<div class='alert alert-success small'>Data aparatur berhasil diperbarui!</div>";
    }
}

// C. Hapus Aparatur
if (isset($_GET['action']) && $_GET['action'] == 'delete') {
    $id_delete = (int)$_GET['id'];
    if (mysqli_query($koneksi, "DELETE FROM tb_aparatur WHERE id_aparatur = $id_delete")) {
        echo "<div class='alert alert-danger small'>Data aparatur berhasil dihapus dari sistem.</div>";
    }
}

// ==========================================
// 2. QUERY AMBIL DATA TERBARU
// ==========================================
$result_aparatur = mysqli_query($koneksi, "SELECT * FROM tb_aparatur ORDER BY no_urut ASC");
?>

<div class="d-flex justify-content-between align-items-center mb-4 border-bottom pb-2">
    <h3 class="fw-bold text-dark text-uppercase mb-0" style="font-size: 1.3rem;">
        <i class="fas fa-users text-warning me-2"></i>Kelola Struktur Aparatur Desa
    </h3>
    <!-- Tombol Trigger Modal Tambah -->
    <button class="btn btn-sm btn-success fw-bold text-uppercase" data-bs-toggle="modal" data-bs-target="#modalTambah">
        <i class="fas fa-user-plus me-1"></i> Tambah Personel
    </button>
</div>

<!-- TABEL UTAMA MANAJEMEN APARATUR -->
<div class="table-responsive">
    <table class="table table-bordered table-striped table-hover align-middle small">
        <thead class="table-dark text-uppercase text-center" style="font-size: 0.75rem;">
            <tr>
                <th style="width: 8%;">No Urut</th>
                <th style="width: 35%;">Nama Pejabat / Staf</th>
                <th style="width: 30%;">Jabatan</th>
                <th style="width: 15%;">Golongan Kategori</th>
                <th style="width: 12%;">Aksi</th>
            </tr>
        </thead>
        <tbody>
            <?php while ($row = mysqli_fetch_assoc($result_aparatur)) : ?>
                <tr>
                    <td class="text-center fw-bold"><?php echo $row['no_urut']; ?></td>
                    <td class="fw-bold text-dark"><?php echo htmlspecialchars($row['nama']); ?></td>
                    <td><?php echo htmlspecialchars($row['jabatan']); ?></td>
                    <td class="text-center"><span class="badge bg-secondary text-uppercase" style="font-size: 10px;"><?php echo $row['kategori']; ?></span></td>
                    <td class="text-center">
                        <!-- Tombol Aksi Edit (Trigger Modal) -->
                        <button class="btn btn-sm btn-warning p-1 px-2" data-bs-toggle="modal" data-bs-target="#modalEdit<?php echo $row['id_aparatur']; ?>" title="Edit Data">
                            <i class="fas fa-edit"></i>
                        </button>
                        <!-- Tombol Aksi Hapus -->
                        <a href="dashboard.php?page=aparatur&action=delete&id=<?php echo $row['id_aparatur']; ?>" class="btn btn-sm btn-danger p-1 px-2" onclick="return confirm('Apakah Anda yakin ingin menghapus personel ini?')" title="Hapus Data">
                            <i class="fas fa-trash"></i>
                        </a>
                    </td>
                </tr>

                <!-- MODAL EDIT DATA (Dibuat looping dinamis di dalam table) -->
                <div class="modal fade" id="modalEdit<?php echo $row['id_aparatur']; ?>" $_GET tabindex="-1" aria-hidden="true">
                    <div class="modal-dialog">
                        <div class="modal-content text-start">
                            <form action="" method="POST">
                                <div class="modal-header bg-warning">
                                    <h5 class="modal-title fw-bold text-uppercase small"><i class="fas fa-edit me-1"></i> Edit Aparatur Desa</h5>
                                    <button type="button" class="btn-close" data-bs-toggle="modal"></button>
                                </div>
                                <div class="modal-body">
                                    <input type="hidden" name="id_aparatur" value="<?php echo $row['id_aparatur']; ?>">
                                    <div class="mb-3">
                                        <label class="form-label small fw-bold text-muted">Nama Lengkap & Gelar</label>
                                        <input type="text" class="form-control" name="nama" value="<?php echo htmlspecialchars($row['nama']); ?>" required>
                                    </div>
                                    <div class="mb-3">
                                        <label class="form-label small fw-bold text-muted">Jabatan Resmi</label>
                                        <input type="text" class="form-control" name="jabatan" value="<?php echo htmlspecialchars($row['jabatan']); ?>" required>
                                    </div>
                                    <div class="mb-3">
                                        <label class="form-label small fw-bold text-muted">Kategori Penempatan</label>
                                        <select class="form-select" name="kategori" required>
                                            <option value="pimpinan" <?php echo ($row['kategori'] == 'pimpinan') ? 'selected' : ''; ?>>Pimpinan Inti (Kades/Sekdes)</option>
                                            <option value="kasi_kaur" <?php echo ($row['kategori'] == 'kasi_kaur') ? 'selected' : ''; ?>>Seksi (Kasi) & Urusan (Kaur)</option>
                                            <option value="kamituwo" <?php echo ($row['kategori'] == 'kamituwo') ? 'selected' : ''; ?>>Kepala Dusun (Kamituwo)</option>
                                            <option value="staf" <?php echo ($row['kategori'] == 'staf') ? 'selected' : ''; ?>>Staf Teknis Pelaksana</option>
                                        </select>
                                    </div>
                                </div>
                                <div class="modal-footer">
                                    <button type="button" class="btn btn-sm btn-secondary" data-bs-dismiss="modal">Batal</button>
                                    <button type="submit" name="edit_aparatur" class="btn btn-sm btn-success fw-bold">Simpan Perubahan</button>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            <?php endwhile; ?>
        </tbody>
    </table>
</div>

<!-- MODAL TAMBAH DATA -->
<div class="modal fade" id="modalTambah" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <form action="" method="POST">
                <div class="modal-header bg-success text-white">
                    <h5 class="modal-title fw-bold text-uppercase small"><i class="fas fa-user-plus me-1"></i> Tambah Aparatur Desa Baru</h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body text-start">
                    <div class="mb-3">
                        <label class="form-label small fw-bold text-muted">Nama Lengkap & Gelar</label>
                        <input type="text" class="form-control" name="nama" placeholder="Contoh: NAMA, S.IP" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label small fw-bold text-muted">Jabatan Resmi</label>
                        <input type="text" class="form-control" name="jabatan" placeholder="Contoh: Staf Urusan Keuangan" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label small fw-bold text-muted">Kategori Penempatan</label>
                        <select class="form-select" name="kategori" required>
                            <option value="pimpinan">Pimpinan Inti (Kades/Sekdes)</option>
                            <option value="kasi_kaur">Seksi (Kasi) & Urusan (Kaur)</option>
                            <option value="kamituwo">Kepala Dusun (Kamituwo)</option>
                            <option value="staf" selected>Staf Teknis Pelaksana</option>
                        </select>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-sm btn-secondary" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" name="tambah_aparatur" class="btn btn-sm btn-success fw-bold">Tambah Data</button>
                </div>
            </form>
        </div>
    </div>
</div>