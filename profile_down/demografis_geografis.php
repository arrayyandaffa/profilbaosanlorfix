<?php
include '../koneksi.php';

/** @var mysqli $koneksi */

// 1. Ambil data statistik kuantitatif global
$query_stat = mysqli_query($koneksi, "SELECT * FROM tb_statistik_desa");
$statistik = [];
while ($row = mysqli_fetch_assoc($query_stat)) {
    $statistik[$row['nama_aset']] = $row['jumlah_nilai'];
}

// 2. Ambil data geografis perbatasan
$query_geo = mysqli_query($koneksi, "SELECT * FROM tb_geografis LIMIT 1");
$geo = mysqli_fetch_assoc($query_geo);

// 3. Ambil data array nama-nama dusun berdasarkan pimpinan wilayah (Kamituwo)
$query_dusun = mysqli_query($koneksi, "SELECT REPLACE(jabatan, 'Kamituwo ', '') AS nama_dusun FROM tb_aparatur WHERE kategori = 'kamituwo' ORDER BY no_urut ASC");
$daftar_dusun = [];
while ($d = mysqli_fetch_assoc($query_dusun)) {
    $daftar_dusun[] = ucwords(strtolower($d['nama_dusun']));
}
$total_dusun = count($daftar_dusun);
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no" />
    <title>Geografis & Demografi - Desa Baosan Lor</title>
    <link rel="icon" type="image/x-icon" href="../assets/favicon.ico" />
    <script src="https://use.fontawesome.com/releases/v6.3.0/js/all.js" crossorigin="anonymous"></script>
    <link href="https://fonts.googleapis.com/css?family=Montserrat:400,700" rel="stylesheet" type="text/css" />
    <link href="https://fonts.googleapis.com/css?family=Roboto+Slab:400,100,300,700" rel="stylesheet" type="text/css" />
    <link href="../css/styles.css" rel="stylesheet" />
    <style>
        body { font-family: 'Montserrat', sans-serif; background-color: #f8f9fa; }
        #mainNav { background-color: #212529 !important; padding-top: 1rem !important; padding-bottom: 1rem !important; }
        .page-header { background-color: #212529; color: #fff; padding: 6rem 0 4rem 0; }
        .text-section { font-family: 'Roboto Slab', serif; line-height: 1.8; font-size: 1.05rem; }
        .dropdown-menu { background-color: #212529; border: none; }
        .dropdown-item { color: rgba(255, 255, 255, 0.7); font-size: 0.85rem; padding: 0.5rem 1.5rem; }
        .dropdown-item:hover { background-color: #ffc800; color: #212529; }
        .badge-geo { background-color: #e9ecef; color: #495057; font-weight: 600; border-left: 3px solid #1abc9c; }
    </style>
</head>

<body>
    <!-- Navigation-->
    <nav class="navbar navbar-expand-lg navbar-dark fixed-top" id="mainNav">
        <div class="container-fluid px-xl-4 px-lg-3 px-md-2">
            <a class="navbar-brand d-flex align-items-center me-xl-3 me-lg-1" href="../index.php" style="text-decoration: none;">
                <img src="../assets/img/logos/Lambang_Kabupaten_Ponorogo_1969.png" alt="Logo Ponorogo" style="height: 44px; width: auto; margin-right: 8px;" />
                <div class="d-flex flex-column align-items-start lh-1" style="text-align: left;">
                    <span class="fs-4 text-uppercase" style="letter-spacing: 0.5px; font-weight: 800; color: #1abc9c;">BAOSAN <span class="text-white">LOR</span></span>
                    <span class="text-muted text-uppercase mt-1" style="font-size: 0.6rem; letter-spacing: 1px; font-weight: 600;">Portal Resmi Pemerintah</span>
                </div>
            </a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarResponsive" aria-controls="navbarResponsive" aria-expanded="false" aria-label="Toggle navigation">Menu <i class="fas fa-bars ms-1"></i></button>
            <div class="collapse navbar-collapse" id="navbarResponsive">
                <ul class="navbar-nav ms-auto text-uppercase align-items-center" style="font-size: 0.72rem; font-weight: 700; gap: 1px;">
                    <li class="nav-item dropdown">
                        <a class="nav-link lh-sm dropdown-toggle active" style="padding: 0.5rem 4px !important; white-space: nowrap;" href="#" id="navbarProfil" role="button" data-bs-toggle="dropdown" aria-expanded="false">Profil</a>
                        <ul class="dropdown-menu shadow-sm" aria-labelledby="navbarProfil">
                            <li><a class="dropdown-item text-capitalize py-2" href="sejarah_visimisi.php">Sejarah & Visi Misi</a></li>
                            <li><a class="dropdown-item text-capitalize py-2" href="demografis_geografis.php">Geografis & Demografi</a></li>
                        </ul>
                    </li>
                    <li class="nav-item"><a class="nav-link lh-sm" style="padding: 0.5rem 4px !important; white-space: nowrap;" href="../index.php#geografis">Peta Desa</a></li>
                    <li class="nav-item"><a class="nav-link lh-sm" style="padding: 0.5rem 4px !important; white-space: nowrap;" href="../index.php#news">Berita</a></li>
                    <li class="nav-item dropdown">
                        <a class="nav-link lh-sm dropdown-toggle" style="padding: 0.5rem 4px !important; white-space: nowrap;" href="#" id="navbarStatistik" role="button" data-bs-toggle="dropdown" aria-expanded="false">Statistik</a>
                        <ul class="dropdown-menu shadow-sm" aria-labelledby="navbarStatistik">
                            <li><a class="dropdown-item text-capitalize py-2" href="../sarana_down/prasarana_fasilitas.php">Sarana & Prasarana</a></li>
                            <li><a class="dropdown-item text-capitalize py-2" href="../keuangan_down/keuangan_aset.php">Transparansi Keuangan</a></li>
                        </ul>
                    </li>
                    <li class="nav-item dropdown">
                        <a class="nav-link lh-sm dropdown-toggle" style="padding: 0.5rem 4px !important; white-space: nowrap;" href="#" id="navbarPotensi" role="button" data-bs-toggle="dropdown" aria-expanded="false">Potensi</a>
                        <ul class="dropdown-menu shadow-sm" aria-labelledby="navbarPotensi">
                            <li><a class="dropdown-item text-capitalize py-2" href="../potensi_down/potensi_ekonomi.php">Potensi Ekonomi & SDA</a></li>
                        </ul>
                    </li>
                    <li class="nav-item dropdown">
                        <a class="nav-link lh-sm dropdown-toggle" style="padding: 0.5rem 4px !important; white-space: nowrap;" href="#" id="navbarPemdes" role="button" data-bs-toggle="dropdown" aria-expanded="false">Pemerintah</a>
                        <ul class="dropdown-menu shadow-sm" aria-labelledby="navbarPemdes">
                            <li><a class="dropdown-item text-capitalize py-2" href="../pemerintah_down/aparatur_desa.php">Aparatur Desa</a></li>
                            <li><a class="dropdown-item text-capitalize py-2" href="../pemerintah_down/lembaga.php">Lembaga Desa (BPD/PKK/LPMD)</a></li>
                        </ul>
                    </li>
                    <li class="nav-item"><a class="nav-link lh-sm" style="padding: 0.5rem 4px !important; white-space: nowrap;" href="../index.php#contact">Kontak</a></li>
                </ul>
            </div>
        </div>
    </nav>

    <header class="page-header text-center">
        <div class="container">
            <h1 class="text-uppercase fw-bold mb-2" style="color: #ffc800;">Geografis & Demografi</h1>
            <p class="lead mb-0 text-muted small">Analisis Wilayah Kependudukan dan Geografis Desa Baosan Lor</p>
        </div>
    </header>

    <div class="container my-5">
        <div class="row">
            <!-- AREA KIRI: GEOGRAFIS -->
            <div class="col-lg-5 mb-4">
                <div class="card shadow-sm border-0 p-4 bg-white h-100">
                    <h4 class="fw-bold mb-4 text-dark text-uppercase" style="border-left: 4px solid #ffc800; padding-left: 10px;">Kondisi Geografis</h4>
                    <div class="text-section text-secondary small mb-4">
                        <p>Desa Baosan Lor merupakan salah satu dari 11 desa di wilayah administrasi Kecamatan Ngrayun, Kabupaten Ponorogo. Terletak kurang lebih 6 km ke arah Barat dari pusat pemerintahan Kecamatan Ngrayun, desa ini memiliki bentang wilayah seluas <strong><?php echo number_format($statistik['luas_wilayah'], 0, ',', '.'); ?> Ha</strong>. Secara topografi, wilayah desa terbagi ke dalam <?php echo $total_dusun; ?> wilayah Dukuh utama:</p>
                        <ol class="ps-3 fw-bold text-dark">
                            <?php foreach ($daftar_dusun as $dsn) : ?>
                                <li>Dukuh <?php echo $dsn; ?></li>
                            <?php endforeach; ?>
                        </ol>
                    </div>

                    <h5 class="fw-bold text-dark text-uppercase small mb-3">Batas Wilayah Administrasi</h5>
                    <div class="p-3 badge-geo rounded mb-2 small"><strong>Sebelah Utara:</strong> <?php echo htmlspecialchars($geo['batas_utara']); ?></div>
                    <div class="p-3 badge-geo rounded mb-2 small"><strong>Sebelah Timur:</strong> <?php echo htmlspecialchars($geo['batas_timur']); ?></div>
                    <div class="p-3 badge-geo rounded mb-2 small"><strong>Sebelah Selatan:</strong> <?php echo htmlspecialchars($geo['batas_selatan']); ?></div>
                    <div class="p-3 badge-geo rounded mb-3 small"><strong>Sebelah Barat:</strong> <?php echo htmlspecialchars($geo['batas_barat']); ?></div>
                </div>
            </div>

            <!-- AREA KANAN: TABEL DEMOGRAFI -->
            <div class="col-lg-7 mb-4">
                <div class="card shadow-sm border-0 p-4 bg-white">
                    <h4 class="fw-bold mb-4 text-dark text-uppercase" style="border-left: 4px solid #ffc800; padding-left: 10px;">Struktur Penduduk Desa</h4>
                    <p class="text-muted small">Total penduduk Desa Baosan Lor tercatat sebanyak <strong><?php echo number_format($statistik['jumlah_penduduk'], 0, ',', '.'); ?> Jiwa</strong> dengan akumulasi <strong><?php echo number_format($statistik['jumlah_kk'], 0, ',', '.'); ?> Kepala Keluarga (KK)</strong>.</p>

                    <ul class="nav nav-tabs text-uppercase small font-weight-bold" id="demografiTab" role="tablist">
                        <li class="nav-item"><button class="nav-link active" id="umur-tab" data-bs-toggle="tab" data-bs-target="#umur" type="button" role="tab">Gol. Umur</button></li>
                        <li class="nav-item"><button class="nav-link" id="kerja-tab" data-bs-toggle="tab" data-bs-target="#kerja" type="button" role="tab">Pekerjaan</button></li>
                        <li class="nav-item"><button class="nav-link" id="sekolah-tab" data-bs-toggle="tab" data-bs-target="#sekolah" type="button" role="tab">Pendidikan</button></li>
                        <li class="nav-item"><button class="nav-link" id="sejahtera-tab" data-bs-toggle="tab" data-bs-target="#sejahtera" type="button" role="tab">Kesejahteraan</button></li>
                    </ul>

                    <div class="tab-content pt-3" id="demografiTabContent">
                        <!-- TAB 1: GOLONGAN UMUR -->
                        <div class="tab-pane fade show active" id="umur" role="tabpanel">
                            <div class="table-responsive">
                                <table class="table table-sm table-striped align-middle small">
                                    <thead class="table-dark">
                                        <tr><th>Golongan Umur</th><th>Laki-Laki</th><th>Perempuan</th><th>Total</th></tr>
                                    </thead>
                                    <tbody>
                                        <?php
                                        $tot_lk = 0; $tot_pr = 0; $tot_all = 0;
                                        $q_umur = mysqli_query($koneksi, "SELECT * FROM tb_demografi_detail WHERE jenis_tabel='umur'");
                                        while ($r = mysqli_fetch_assoc($q_umur)) : 
                                            $sub_tot = $r['nilai_1'] + $r['nilai_2'];
                                            $tot_lk += $r['nilai_1']; $tot_pr += $r['nilai_2']; $tot_all += $sub_tot;
                                        ?>
                                            <tr>
                                                <td><?php echo htmlspecialchars($r['nama_kategori']); ?></td>
                                                <td><?php echo number_format($r['nilai_1'], 0, ',', '.'); ?></td>
                                                <td><?php echo number_format($r['nilai_2'], 0, ',', '.'); ?></td>
                                                <td class="fw-bold"><?php echo number_format($sub_tot, 0, ',', '.'); ?></td>
                                            </tr>
                                        <?php endwhile; ?>
                                        <tr class="table-warning fw-bold"><td>JUMLAH TOTAL</td><td><?php echo number_format($tot_lk, 0, ',', '.'); ?></td><td><?php echo number_format($tot_pr, 0, ',', '.'); ?></td><td><?php echo number_format($tot_all, 0, ',', '.'); ?></td></tr>
                                    </tbody>
                                </table>
                            </div>
                        </div>

                        <!-- TAB 2: PEKERJAAN -->
                        <div class="tab-pane fade" id="kerja" role="tabpanel">
                            <div class="table-responsive">
                                <table class="table table-sm table-striped align-middle small">
                                    <thead class="table-dark">
                                        <tr><th style="width: 10%;">No</th><th>Mata Pencaharian</th><th>Jumlah (Orang)</th></tr>
                                    </thead>
                                    <tbody>
                                        <?php
                                        $no = 1; $tot_kerja = 0;
                                        $q_kerja = mysqli_query($koneksi, "SELECT * FROM tb_demografi_detail WHERE jenis_tabel='pekerjaan'");
                                        while ($r = mysqli_fetch_assoc($q_kerja)) : $tot_kerja += $r['nilai_1'];
                                        ?>
                                            <tr>
                                                <td><?php echo $no++; ?></td>
                                                <td><?php echo htmlspecialchars($r['nama_kategori']); ?></td>
                                                <td class="fw-bold"><?php echo number_format($r['nilai_1'], 0, ',', '.'); ?></td>
                                            </tr>
                                        <?php endwhile; ?>
                                        <tr class="table-warning fw-bold"><td colspan="2">JUMLAH</td><td><?php echo number_format($tot_kerja, 0, ',', '.'); ?></td></tr>
                                    </tbody>
                                </table>
                            </div>
                        </div>

                        <!-- TAB 3: PENDIDIKAN -->
                        <div class="tab-pane fade" id="sekolah" role="tabpanel">
                            <div class="table-responsive">
                                <table class="table table-sm table-striped align-middle small">
                                    <thead class="table-dark">
                                        <tr><th style="width: 10%;">No</th><th>Tingkat Pendidikan</th><th>Jumlah Penduduk</th></tr>
                                    </thead>
                                    <tbody>
                                        <?php
                                        $no = 1; $tot_sekolah = 0;
                                        $q_sekolah = mysqli_query($koneksi, "SELECT * FROM tb_demografi_detail WHERE jenis_tabel='pendidikan'");
                                        while ($r = mysqli_fetch_assoc($q_sekolah)) : $tot_sekolah += $r['nilai_1'];
                                        ?>
                                            <tr>
                                                <td><?php echo $no++; ?></td>
                                                <td><?php echo htmlspecialchars($r['nama_kategori']); ?></td>
                                                <td class="fw-bold"><?php echo number_format($r['nilai_1'], 0, ',', '.'); ?></td>
                                            </tr>
                                        <?php endwhile; ?>
                                        <tr class="table-warning fw-bold"><td colspan="2">JUMLAH</td><td><?php echo number_format($tot_sekolah, 0, ',', '.'); ?></td></tr>
                                    </tbody>
                                </table>
                            </div>
                        </div>

                        <!-- TAB 4: KESEJAHTERAAN -->
                        <div class="tab-pane fade" id="sejahtera" role="tabpanel">
                            <div class="table-responsive">
                                <table class="table table-sm table-striped align-middle small">
                                    <thead class="table-dark">
                                        <tr><th style="width: 10%;">No</th><th>Tingkat Kesejahteraan Ekonomi</th><th>Jumlah Kepala Keluarga</th></tr>
                                    </thead>
                                    <tbody>
                                        <?php
                                        $no = 1;
                                        $q_sejahtera = mysqli_query($koneksi, "SELECT * FROM tb_demografi_detail WHERE jenis_tabel='kesejahteraan'");
                                        while ($r = mysqli_fetch_assoc($q_sejahtera)) :
                                        ?>
                                            <tr>
                                                <td><?php echo $no++; ?></td>
                                                <td><?php echo htmlspecialchars($r['nama_kategori']); ?></td>
                                                <td class="fw-bold"><?php echo number_format($r['nilai_1'], 0, ',', '.'); ?></td>
                                            </tr>
                                        <?php endwhile; ?>
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Footer Bagian Atas: Informasi & Akses Navigasi -->
    <footer class="bg-dark text-white pt-5 pb-4 border-top border-secondary" style="font-size: 0.85rem;">
        <div class="container">
            <div class="row g-4">

                <!-- Kolom 1: Profil Ringkas Pemerintah Desa -->
                <div class="col-lg-4 col-md-6">
                    <h5 class="text-uppercase fw-bold mb-3 text-warning" style="font-size: 1rem; letter-spacing: 0.5px;">
                        <img src="../assets/img/logos/Lambang_Kabupaten_Ponorogo_1969.png" alt="Logo Ponorogo" style="height: 30px; width: auto; margin-right: 8px;">
                        Baosan Lor
                    </h5>
                    <p class="text-muted small lh-lg mb-3">
                        Portal Layanan Informasi Elektronik Resmi Pemerintah Desa Baosan Lor, Kecamatan Ngrayun, Kabupaten Ponorogo. Berkomitmen mewujudkan keterbukaan informasi publik dan pelayanan prima bagi seluruh masyarakat.
                    </p>
                </div>

                <!-- Kolom 2: Tautan Akses Navigasi Cepat -->
                <div class="col-lg-2 col-md-6">
                    <h5 class="text-uppercase fw-bold mb-3 text-white" style="font-size: 0.9rem; letter-spacing: 0.5px; border-bottom: 2px solid #1abc9c; padding-bottom: 5px; display: inline-block;">
                        Profil Desa
                    </h5>
                    <ul class="list-unstyled d-flex flex-column gap-2 text-muted small">
                        <li><a href="../profile_down/sejarah_visimisi.php" class="text-muted text-decoration-none hover-warning"><i class="fas fa-chevron-right me-1 text-xs"></i> Sejarah & Visi Misi</a></li>
                        <li><a href="../profile_down/demografis_geografis.php" class="text-muted text-decoration-none hover-warning"><i class="fas fa-chevron-right me-1 text-xs"></i> Geografis & Demografi</a></li>
                        <li><a href="../index.php#geografis" class="text-muted text-decoration-none hover-warning"><i class="fas fa-chevron-right me-1 text-xs"></i> Peta Wilayah</a></li>
                        <li><a href="../pemerintah_down/lembaga.php" class="text-muted text-decoration-none hover-warning"><i class="fas fa-chevron-right me-1 text-xs"></i> Lembaga Desa</a></li>
                    </ul>
                </div>

                <!-- Kolom 3: Tautan Informasi Publik -->
                <div class="col-lg-2 col-md-6">
                    <h5 class="text-uppercase fw-bold mb-3 text-white" style="font-size: 0.9rem; letter-spacing: 0.5px; border-bottom: 2px solid #1abc9c; padding-bottom: 5px; display: inline-block;">
                        Keterbukaan
                    </h5>
                    <ul class="list-unstyled d-flex flex-column gap-2 text-muted small">
                        <li><a href="../index.php#news" class="text-muted text-decoration-none"><i class="fas fa-chevron-right me-1 text-xs"></i> Berita Kegiatan</a></li>
                        <li><a href="../sarana_down/prasarana_fasilitas.php" class="text-muted text-decoration-none"><i class="fas fa-chevron-right me-1 text-xs"></i> Sarana & Prasarana</a></li>
                        <li><a href="../keuangan_down/keuangan_aset.php" class="text-muted text-decoration-none"><i class="fas fa-chevron-right me-1 text-xs"></i> Transparansi Dana</a></li>
                        <li><a href="../potensi_down/potensi_ekonomi.php" class="text-muted text-decoration-none"><i class="fas fa-chevron-right me-1 text-xs"></i> Potensi Ekonomi</a></li>
                    </ul>
                </div>

                <!-- Kolom 4: Hubungi Pusat Pelayanan -->
                <div class="col-lg-4 col-md-6">
                    <h5 class="text-uppercase fw-bold mb-3 text-white" style="font-size: 0.9rem; letter-spacing: 0.5px; border-bottom: 2px solid #ffc800; padding-bottom: 5px; display: inline-block;">
                        Sekretariat Desa
                    </h5>
                    <ul class="list-unstyled text-muted small d-flex flex-column gap-2">
                        <li class="d-flex align-items-start mb-1">
                            <i class="fas fa-map-marker-alt text-warning mt-1 me-2"></i>
                            <span>Jl. Raya Ngrayun No. 01, Kantor Desa Baosan Lor, Kec. Ngrayun, Kab. Ponorogo, Jawa Timur 63464</span>
                        </li>
                        <li class="d-flex align-items-center mb-1">
                            <i class="fas fa-envelope text-warning me-2"></i>
                            <span>baosanlor.06@gmail.com</span>
                        </li>
                        <li class="d-flex align-items-start">
                            <i class="fas fa-clock text-warning mt-1 me-2"></i>
                            <span>Senin - Jumat | 08.00 - 15.00 WIB<br><small class="text-muted">(Kecuali hari libur nasional)</small></span>
                        </li>
                    </ul>
                </div>
            </div>
        </div>
    </footer>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.2.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>