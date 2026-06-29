<?php
// admin/form_demografi.php
if (!isset($koneksi)) { 
    die("Akses langsung tidak diizinkan."); 
}

// Prosedur Simpan Perubahan Angka Demografi
if (isset($_POST['update_demografi'])) {
    // 1. Update data untuk tabel umur (memiliki nilai_1 dan nilai_2)
    if (isset($_POST['umur'])) {
        foreach ($_POST['umur'] as $id => $val) {
            $id = (int)$id;
            $lk = (int)$val['lk'];
            $pr = (int)$val['pr'];
            mysqli_query($koneksi, "UPDATE tb_demografi_detail SET nilai_1 = $lk, nilai_2 = $pr WHERE id_demografi = $id");
        }
    }

    // 2. Update data untuk tabel selain umur (hanya memiliki nilai_1)
    if (isset($_POST['tunggal'])) {
        foreach ($_POST['tunggal'] as $id => $val) {
            $id = (int)$id;
            $nilai = (int)$val;
            mysqli_query($koneksi, "UPDATE tb_demografi_detail SET nilai_1 = $nilai WHERE id_demografi = $id");
        }
    }

    echo "<div class='alert alert-success alert-dismissible fade show small' role='alert'>
            <i class='fas fa-check-circle me-2'></i>Data Struktur Rincian Penduduk Desa Berhasil Diperbarui!
            <button type='button' class='btn-close' data-bs-dismiss='alert'></button>
          </div>";
}
?>

<div class="d-flex justify-content-between align-items-center mb-4 border-bottom pb-2">
    <h3 class="fw-bold text-dark text-uppercase mb-0" style="font-size: 1.3rem;">
        <i class="fas fa-users-cog text-danger me-2"></i>Kelola Rincian Data Demografi
    </h3>
    <span class="badge bg-danger text-uppercase py-2 px-3 small">Penduduk CMS</span>
</div>

<p class="text-muted small">Pihak desa dapat mengubah data rincian kuantitatif kependudukan melalui tab-tab klasifikasi di bawah ini secara berkala.</p>

<form action="" method="POST" class="mt-4">
    <!-- Navigasi Tab di Dashboard Admin -->
    <ul class="nav nav-tabs text-uppercase small fw-bold mb-3" id="adminDemografiTab" role="tablist">
        <li class="nav-item">
            <button class="nav-link active" id="adm-umur-tab" data-bs-toggle="tab" data-bs-target="#adm-umur" type="button" role="tab">1. Gol. Umur</button>
        </li>
        <li class="nav-item">
            <button class="nav-link" id="adm-kerja-tab" data-bs-toggle="tab" data-bs-target="#adm-kerja" type="button" role="tab">2. Pekerjaan</button>
        </li>
        <li class="nav-item">
            <button class="nav-link" id="adm-sekolah-tab" data-bs-toggle="tab" data-bs-target="#adm-sekolah" type="button" role="tab">3. Pendidikan</button>
        </li>
        <li class="nav-item">
            <button class="nav-link" id="adm-sejahtera-tab" data-bs-toggle="tab" data-bs-target="#adm-sejahtera" type="button" role="tab">4. Kesejahteraan</button>
        </li>
    </ul>

    <div class="tab-content border p-3 bg-light rounded shadow-sm" id="adminDemografiTabContent">
        
        <!-- TAB 1: GOLONGAN UMUR -->
        <div class="tab-pane fade show active" id="adm-umur" role="tabpanel">
            <p class="text-muted small mb-3">*Masukkan jumlah jiwa berdasarkan jenis kelamin pada tiap kelompok usia.</p>
            <div class="table-responsive">
                <table class="table table-sm table-bordered align-middle bg-white small">
                    <thead class="table-secondary text-uppercase" style="font-size: 11px;">
                        <tr>
                            <th>Kategori Umur</th>
                            <th style="width: 25%;">Laki-Laki (Orang)</th>
                            <th style="width: 25%;">Perempuan (Orang)</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        $q = mysqli_query($koneksi, "SELECT * FROM tb_demografi_detail WHERE jenis_tabel='umur'");
                        while ($r = mysqli_fetch_assoc($q)) :
                        ?>
                            <tr>
                                <td class="fw-bold text-secondary"><?php echo htmlspecialchars($r['nama_kategori']); ?></td>
                                <td>
                                    <input type="number" class="form-control form-control-sm" name="umur[<?php echo $r['id_demografi']; ?>][lk]" value="<?php echo $r['nilai_1']; ?>" required>
                                </td>
                                <td>
                                    <input type="number" class="form-control form-control-sm" name="umur[<?php echo $r['id_demografi']; ?>][pr]" value="<?php echo $r['nilai_2']; ?>" required>
                                </td>
                            </tr>
                        <?php endwhile; ?>
                    </tbody>
                </table>
            </div>
        </div>

        <!-- TAB 2: PEKERJAAN -->
        <div class="tab-pane fade" id="adm-kerja" role="tabpanel">
            <p class="text-muted small mb-3">*Masukkan jumlah warga yang berprofesi pada sektor di bawah ini.</p>
            <div class="table-responsive">
                <table class="table table-sm table-bordered align-middle bg-white small">
                    <thead class="table-secondary text-uppercase" style="font-size: 11px;">
                        <tr>
                            <th>Jenis Mata Pencaharian</th>
                            <th style="width: 35%;">Jumlah Total (Orang)</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        $q = mysqli_query($koneksi, "SELECT * FROM tb_demografi_detail WHERE jenis_tabel='pekerjaan'");
                        while ($r = mysqli_fetch_assoc($q)) :
                        ?>
                            <tr>
                                <td class="fw-bold text-secondary"><?php echo htmlspecialchars($r['nama_kategori']); ?></td>
                                <td>
                                    <input type="number" class="form-control form-control-sm" name="tunggal[<?php echo $r['id_demografi']; ?>]" value="<?php echo $r['nilai_1']; ?>" required>
                                </td>
                            </tr>
                        <?php endwhile; ?>
                    </tbody>
                </table>
            </div>
        </div>

        <!-- TAB 3: PENDIDIKAN -->
        <div class="tab-pane fade" id="adm-sekolah" role="tabpanel">
            <p class="text-muted small mb-3">*Masukkan jumlah warga berdasarkan status kelulusan/tingkat pendidikan terakhir.</p>
            <div class="table-responsive">
                <table class="table table-sm table-bordered align-middle bg-white small">
                    <thead class="table-secondary text-uppercase" style="font-size: 11px;">
                        <tr>
                            <th>Tingkat Pendidikan</th>
                            <th style="width: 35%;">Jumlah Total (Orang)</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        $q = mysqli_query($koneksi, "SELECT * FROM tb_demografi_detail WHERE jenis_tabel='pendidikan'");
                        while ($r = mysqli_fetch_assoc($q)) :
                        ?>
                            <tr>
                                <td class="fw-bold text-secondary"><?php echo htmlspecialchars($r['nama_kategori']); ?></td>
                                <td>
                                    <input type="number" class="form-control form-control-sm" name="tunggal[<?php echo $r['id_demografi']; ?>]" value="<?php echo $r['nilai_1']; ?>" required>
                                </td>
                            </tr>
                        <?php endwhile; ?>
                    </tbody>
                </table>
            </div>
        </div>

        <!-- TAB 4: KESEJAHTERAAN -->
        <div class="tab-pane fade" id="adm-sejahtera" role="tabpanel">
            <p class="text-muted small mb-3">*Masukkan jumlah Kepala Keluarga (KK) berdasarkan klaster ekonomi mandiri.</p>
            <div class="table-responsive">
                <table class="table table-sm table-bordered align-middle bg-white small">
                    <thead class="table-secondary text-uppercase" style="font-size: 11px;">
                        <tr>
                            <th>Tingkat Kesejahteraan Ekonomi</th>
                            <th style="width: 35%;">Jumlah Kepala Keluarga (KK)</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        $q = mysqli_query($koneksi, "SELECT * FROM tb_demografi_detail WHERE jenis_tabel='kesejahteraan'");
                        while ($r = mysqli_fetch_assoc($q)) :
                        ?>
                            <tr>
                                <td class="fw-bold text-secondary"><?php echo htmlspecialchars($r['nama_kategori']); ?></td>
                                <td>
                                    <input type="number" class="form-control form-control-sm" name="tunggal[<?php echo $r['id_demografi']; ?>]" value="<?php echo $r['nilai_1']; ?>" required>
                                </td>
                            </tr>
                        <?php endwhile; ?>
                    </tbody>
                </table>
            </div>
        </div>

    </div>

    <!-- Tombol Simpan Masal -->
    <div class="mt-4 pt-3 border-top text-end">
        <button type="submit" name="update_demografi" class="btn btn-danger fw-bold text-uppercase px-4 py-2 small">
            <i class="fas fa-save me-2"></i>Simpan Seluruh Tabel Demografi
        </button>
    </div>
</form>