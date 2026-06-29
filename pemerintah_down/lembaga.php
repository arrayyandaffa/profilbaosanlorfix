<?php
include '../koneksi.php';
/** @var mysqli $koneksi */

// Ambil semua daftar kategori lembaga untuk nav-tabs
$kategori_lembaga = [];
$query_l = mysqli_query($koneksi, "SELECT * FROM tb_lembaga");
while ($row = mysqli_fetch_assoc($query_l)) {
    $kategori_lembaga[] = $row;
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no" />
    <title>Lembaga Desa - Desa Baosan Lor</title>
    <link rel="icon" type="image/x-icon" href="../assets/favicon.ico" />
    <script src="https://use.fontawesome.com/releases/v6.3.0/js/all.js" crossorigin="anonymous"></script>
    <link href="https://fonts.googleapis.com/css?family=Montserrat:400,700" rel="stylesheet" type="text/css" />
    <link href="https://fonts.googleapis.com/css?family=Roboto+Slab:400,100,300,700" rel="stylesheet" type="text/css" />
    <link href="../css/styles.css" rel="stylesheet" />
    <style>
        body { font-family: 'Montserrat', sans-serif; background-color: #f8f9fa; }
        #mainNav { background-color: #212529 !important; padding-top: 1rem !important; padding-bottom: 1rem !important; }
        .page-header { background-color: #212529; color: #fff; padding: 6rem 0 4rem 0; }
        .dropdown-menu { background-color: #212529; border: none; }
        .dropdown-item { color: rgba(255, 255, 255, 0.7); font-size: 0.85rem; padding: 0.5rem 1.5rem; }
        .dropdown-item:hover { background-color: #ffc800; color: #212529; }
        .nav-tabs .nav-link { color: #495057; font-weight: 700; font-size: 0.8rem; }
        .nav-tabs .nav-link.active { color: #1abc9c !important; border-bottom: 3px solid #1abc9c !important; }
        .table-responsive-custom { max-height: 400px; overflow-y: auto; }
        .table-responsive-custom thead { position: sticky; top: 0; z-index: 2; }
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
                        <a class="nav-link lh-sm dropdown-toggle" style="padding: 0.5rem 4px !important; white-space: nowrap;" href="#" id="navbarProfil" role="button" data-bs-toggle="dropdown" aria-expanded="false">Profil</a>
                        <ul class="dropdown-menu shadow-sm" aria-labelledby="navbarProfil">
                            <li><a class="dropdown-item text-capitalize py-2" href="../profile_down/sejarah_visimisi.php">Sejarah & Visi Misi</a></li>
                            <li><a class="dropdown-item text-capitalize py-2" href="../profile_down/demografis_geografis.php">Geografis & Demografi</a></li>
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
                        <a class="nav-link lh-sm dropdown-toggle active" href="#" id="navbarPemdes" role="button" data-bs-toggle="dropdown" aria-expanded="false">Pemerintah</a>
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
            <h1 class="text-uppercase fw-bold mb-2" style="color: #ffc800;">Lembaga Kemasyarakatan</h1>
            <p class="lead mb-0 text-muted small">Mitra Strategis Pemerintah dalam Pemberdayaan Masyarakat Desa Baosan Lor</p>
        </div>
    </header>

    <div class="container my-5">
        <div class="row justify-content-center">
            <div class="col-lg-11">
                <div class="card shadow-sm border-0 p-4 p-md-5 bg-white">
                    
                    <!-- DINAMIS NAV TABS -->
                    <ul class="nav nav-tabs text-uppercase mb-4" id="lembagaTab" role="tablist">
                        <?php foreach ($kategori_lembaga as $index => $lem) : ?>
                            <li class="nav-item" role="presentation">
                                <button class="nav-link <?php echo ($index === 0) ? 'active' : ''; ?>" id="<?php echo $lem['kode_lembaga']; ?>-tab" data-bs-toggle="tab" data-bs-target="#tab-<?php echo $lem['kode_lembaga']; ?>" type="button" role="tab">
                                    <?php echo ($lem['kode_lembaga'] == 'pkk') ? 'TP-PKK' : text_uppercase_or_custom($lem['kode_lembaga']); ?>
                                </button>
                            </li>
                        <?php endforeach; ?>
                    </ul>

                    <!-- DINAMIS TAB CONTENT -->
                    <div class="tab-content" id="lembagaTabContent">
                        <?php foreach ($kategori_lembaga as $index => $lem) : ?>
                            <div class="tab-pane fade <?php echo ($index === 0) ? 'show active' : ''; ?>" id="tab-<?php echo $lem['kode_lembaga']; ?>" role="tabpanel">
                                <div class="mb-4">
                                    <h5 class="fw-bold text-dark text-uppercase"><?php echo htmlspecialchars($lem['nama_lembaga']); ?></h5>
                                    <p class="text-muted small"><?php echo htmlspecialchars($lem['deskripsi']); ?></p>
                                </div>
                                <div class="table-responsive table-responsive-custom">
                                    <table class="table table-striped table-hover align-middle small">
                                        <thead class="table-dark text-uppercase">
                                            <tr><th style="width: 15%;">No</th><th style="width: 50%;">Nama Pengurus</th><th style="width: 35%;">Jabatan</th></tr>
                                        </thead>
                                        <tbody class="text-secondary">
                                            <?php
                                            $kd_l = $lem['kode_lembaga'];
                                            $q_p = mysqli_query($koneksi, "SELECT * FROM tb_pengurus_lembaga WHERE kode_lembaga='$kd_l' ORDER BY no_urut ASC");
                                            $no = 1;
                                            while ($p = mysqli_fetch_assoc($q_p)) :
                                            ?>
                                                <tr>
                                                    <td><?php echo $no++; ?></td>
                                                    <td class="fw-bold text-dark"><?php echo htmlspecialchars($p['nama_pengurus']); ?></td>
                                                    <td><?php echo htmlspecialchars($p['jabatan']); ?></td>
                                                </tr>
                                            <?php endwhile; ?>
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        <?php endforeach; ?>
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

<?php
// Fungsi helper pembantu penamaan tab agar tetap konsisten kapital
function text_uppercase_or_custom($str) {
    if ($str == 'kartar') return 'Karang Taruna';
    return strtoupper($str);
}
?>