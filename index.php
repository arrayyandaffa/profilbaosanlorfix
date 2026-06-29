<?php
include 'koneksi.php';

// 1. Ambil data konten deskripsi global
$query_konten = mysqli_query($koneksi, "SELECT * FROM tb_konten_deskripsi");
$konten = [];
while ($row = mysqli_fetch_assoc($query_konten)) {
    $konten[$row['key_halaman']] = $row['isi_teks'];
}

// 2. Ambil data angka statistik & sarana
$query_stat = mysqli_query($koneksi, "SELECT * FROM tb_statistik_desa");
$statistik = [];
while ($row = mysqli_fetch_assoc($query_stat)) {
    $statistik[$row['nama_aset']] = $row['jumlah_nilai'];
}
// Ambil data Kepala Desa secara spesifik dari tabel aparatur
$query_kades = mysqli_query($koneksi, "SELECT nama FROM tb_aparatur WHERE jabatan = 'Kepala Desa' LIMIT 1");
$data_kades = mysqli_fetch_assoc($query_kades);

// Jika data kades ditemukan di database, gunakan namanya. Jika kosong, gunakan default "Parlan"
$nama_kades = ($data_kades) ? $data_kades['nama'] : 'Parlan';

// Ambil data detail batas wilayah dari tb_geografis
$query_geo_detail = mysqli_query($koneksi, "SELECT * FROM tb_geografis LIMIT 1");
$geo = mysqli_fetch_assoc($query_geo_detail);

// Ambil semua nama dusun berdasarkan jabatan Kamituwo yang ada di database
$query_dusun = mysqli_query($koneksi, "SELECT REPLACE(jabatan, 'Kamituwo ', '') AS nama_dusun FROM tb_aparatur WHERE kategori = 'kamituwo' ORDER BY no_urut ASC");
$daftar_dusun = [];
while ($d = mysqli_fetch_assoc($query_dusun)) {
    $daftar_dusun[] = ucwords(strtolower($d['nama_dusun']));
}

// Menggabungkan array menjadi teks: "Krajan, Ngembel, dan Galih"
$total_dusun = count($daftar_dusun);
if ($total_dusun > 1) {
    $terakhir = array_pop($daftar_dusun);
    $teks_dusun = implode(', ', $daftar_dusun) . ', dan ' . $terakhir;
} else {
    $teks_dusun = isset($daftar_dusun[0]) ? $daftar_dusun[0] : '-';
}

// Ambil data sponsor yang masa berlakunya masih aktif (belum melewati hari ini)
$query_sponsor = mysqli_query($koneksi, "SELECT * FROM tb_sponsor WHERE berakhir_pada >= CURDATE() ORDER BY id_sponsor ASC");

// Section ini hanya akan muncul di layar jika minimal ada 1 sponsor yang aktif
if (mysqli_num_rows($query_sponsor) > 0) :
?>

    <!DOCTYPE html>
    <html lang="en">

    <head>
        <meta charset="utf-8" />
        <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no" />
        <meta name="description" content="" />
        <meta name="author" content="" />
        <title>Desa Baosan Lor</title>
        <!-- Favicon-->
        <link rel="icon" type="image/x-icon" href="assets/favicon.ico" />
        <!-- Font Awesome icons (free version)-->
        <script src="https://use.fontawesome.com/releases/v6.3.0/js/all.js" crossorigin="anonymous"></script>
        <!-- Google fonts-->
        <link href="https://fonts.googleapis.com/css?family=Montserrat:400,700" rel="stylesheet" type="text/css" />
        <link href="https://fonts.googleapis.com/css?family=Roboto+Slab:400,100,300,700" rel="stylesheet" type="text/css" />
        <!-- Core theme CSS (includes Bootstrap)-->
        <link href="css/styles.css" rel="stylesheet" />
    </head>

    <body id="page-top">
        <!-- Navigation-->
        <nav class="navbar navbar-expand-lg navbar-dark fixed-top" id="mainNav">
            <div class="container-fluid px-xl-4 px-lg-3 px-md-2">

                <a class="navbar-brand d-flex align-items-center me-xl-3 me-lg-1" href="#page-top" style="text-decoration: none;">
                    <img src="assets/img/logos/Lambang_Kabupaten_Ponorogo_1969.png" alt="Logo Ponorogo" style="height: 44px; width: auto; margin-right: 8px;" />
                    <div class="d-flex flex-column align-items-start lh-1" style="text-align: left;">
                        <span class="fs-4 text-uppercase" style="letter-spacing: 0.5px; font-weight: 800; color: #1abc9c;">
                            BAOSAN <span class="text-white">LOR</span>
                        </span>
                        <span class="text-muted text-uppercase mt-1" style="font-size: 0.6rem; letter-spacing: 1px; font-weight: 600;">
                            <?php echo $konten['slogan_portal']; ?>
                        </span>
                    </div>
                </a>

                <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarResponsive"
                    aria-controls="navbarResponsive" aria-expanded="false" aria-label="Toggle navigation">
                    Menu
                    <i class="fas fa-bars ms-1"></i>
                </button>

                <div class="collapse navbar-collapse" id="navbarResponsive">
                    <ul class="navbar-nav ms-auto text-uppercase align-items-center" style="font-size: 0.72rem; font-weight: 700; gap: 1px;">

                        <!-- 2. Dropdown Profil Desa -->
                        <li class="nav-item dropdown">
                            <a class="nav-link lh-sm dropdown-toggle" style="padding: 0.5rem 4px !important; white-space: nowrap;" href="#" id="navbarProfil" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                                Profil
                            </a>
                            <ul class="dropdown-menu shadow-sm" aria-labelledby="navbarProfil">
                                <li><a class="dropdown-item text-capitalize py-2 fw-bold text-primary" href="#Profil Desa"><i class="fas fa-eye me-1"></i> Lihat Bagan Profil</a></li>
                                <li>
                                    <hr class="dropdown-divider">
                                </li>
                                <li><a class="dropdown-item text-capitalize py-2" href="profile_down/sejarah_visimisi.php">Sejarah & Visi Misi</a></li>
                                <li><a class="dropdown-item text-capitalize py-2" href="profile_down/demografis_geografis.php">Geografis & Demografi</a></li>
                            </ul>
                        </li>

                        <!-- 3. Peta Desa -->
                        <li class="nav-item">
                            <a class="nav-link lh-sm" style="padding: 0.5rem 4px !important; white-space: nowrap;" href="#geografis">Peta Desa</a>
                        </li>

                        <!-- 4. Berita -->
                        <li class="nav-item">
                            <a class="nav-link lh-sm" style="padding: 0.5rem 4px !important; white-space: nowrap;" href="#news">Berita</a>
                        </li>

                        <!-- 5. Dropdown Statistik & Layanan (Pecahan Menu Statistik Lama) -->
                        <li class="nav-item dropdown">
                            <a class="nav-link lh-sm dropdown-toggle" style="padding: 0.5rem 4px !important; white-space: nowrap;" href="#" id="navbarStatistik" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                                Statistik
                            </a>
                            <ul class="dropdown-menu shadow-sm" aria-labelledby="navbarStatistik">
                                <li><a class="dropdown-item text-capitalize py-2 fw-bold text-primary" href="#statistik"><i class="fas fa-eye me-1"></i> Lihat Bagan Statistik</a></li>
                                <li>
                                    <hr class="dropdown-divider">
                                </li>
                                <li><a class="dropdown-item text-capitalize py-2" href="sarana_down/prasarana_fasilitas.php">Sarana & Prasarana</a></li>
                                <li><a class="dropdown-item text-capitalize py-2" href="keuangan_down/keuangan_aset.php">Transparansi Keuangan</a></li>
                            </ul>
                        </li>

                        <!-- 6. Dropdown Potensi Desa (Diubah Menjadi Dropdown Folder Terpisah) -->
                        <li class="nav-item dropdown">
                            <a class="nav-link lh-sm dropdown-toggle" style="padding: 0.5rem 4px !important; white-space: nowrap;" href="#" id="navbarPotensi" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                                Potensi
                            </a>
                            <ul class="dropdown-menu shadow-sm" aria-labelledby="navbarPotensi">
                                <li><a class="dropdown-item text-capitalize py-2 fw-bold text-primary" href="#Potensi Desa"><i class="fas fa-eye me-1"></i> Lihat Bagan Potensi</a></li>
                                <li>
                                    <hr class="dropdown-divider">
                                </li>
                                <li><a class="dropdown-item text-capitalize py-2" href="potensi_down/potensi_ekonomi.php">Potensi Ekonomi & SDA</a></li>
                            </ul>
                        </li>

                        <!-- 7. Dropdown Pemerintahan -->
                        <li class="nav-item dropdown">
                            <a class="nav-link lh-sm dropdown-toggle" style="padding: 0.5rem 4px !important; white-space: nowrap;" href="#" id="navbarPemdes" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                                Pemerintah
                            </a>
                            <ul class="dropdown-menu shadow-sm" aria-labelledby="navbarPemdes">
                                <li><a class="dropdown-item text-capitalize py-2 fw-bold text-primary" href="#Pemerintahan Desa"><i class="fas fa-eye me-1"></i> Lihat Bagan Pemerintah Desa</a></li>
                                <li>
                                    <hr class="dropdown-divider">
                                </li>
                                <li><a class="dropdown-item text-capitalize py-2" href="pemerintah_down/aparatur_desa.php">Aparatur Desa</a></li>
                                <li><a class="dropdown-item text-capitalize py-2" href="pemerintah_down/lembaga.php">Lembaga Desa (BPD/PKK/LPMD)</a></li>
                            </ul>
                        </li>

                        <!-- 8. Kontak -->
                        <li class="nav-item">
                            <a class="nav-link lh-sm" style="padding: 0.5rem 4px !important; white-space: nowrap;" href="#Hubungi Kami">Kontak</a>
                        </li>
                    </ul>
                </div>
            </div>
        </nav>

        <!-- Masthead-->
        <header class="masthead">
            <div class="container">
                <div class="masthead-subheading">Selamat Datang di Website Resmi</div>
                <div class="masthead-heading text-uppercase">DESA BAOSAN LOR</div>
                <a class="btn btn-primary btn-xl text-uppercase" href="#Profil Desa">Jelajahi Desa</a>
            </div>
        </header>

        <!-- Profil Desa-->
        <section class="page-section" id="Profil Desa">
            <div class="container">
                <div class="text-center">
                    <h2 class="section-heading text-uppercase">Profil Singkat</h2>
                    <h3 class="section-subheading text-muted">
                        Mengenal lebih dekat Desa Baosan Lor, Kecamatan Ngrayun, Kabupaten Ponorogo.
                    </h3>
                </div>

                <ul class="timeline">
                    <!-- Sejarah Desa -->
                    <li>
                        <div class="timeline-image">
                            <img class="rounded-circle img-fluid" src="assets/img/about/1.png" alt="Sejarah Desa" />
                        </div>
                        <div class="timeline-panel">
                            <div class="timeline-heading">
                                <h4>Sejarah Desa</h4>
                            </div>
                            <div class="timeline-body">
                                <p class="text-muted">
                                    <?php echo nl2br(htmlspecialchars($konten['sejarah_singkat'])); ?>
                                </p>
                            </div>
                        </div>
                    </li>

                    <!-- Kondisi Umum -->
                    <li class="timeline-inverted">
                        <div class="timeline-image">
                            <img class="rounded-circle img-fluid" src="assets/img/about/2.png" alt="Kondisi Desa" />
                        </div>
                        <div class="timeline-panel">
                            <div class="timeline-heading">
                                <h4>Kondisi Desa</h4>
                            </div>
                            <div class="timeline-body">
                                <p class="text-muted">
                                    Desa Baosan Lor mencakup luas wilayah administratif sebesar <strong><?php echo number_format($statistik['luas_wilayah'], 0, ',', '.'); ?> hektare</strong> dengan total cakupan penduduk sebanyak <strong><?php echo number_format($statistik['jumlah_penduduk'], 0, ',', '.'); ?> jiwa</strong>. Mayoritas masyarakat bermata pencaharian di sektor pertanian yang menjadi tulang punggung perekonomian desa.
                                </p>
                            </div>
                        </div>
                    </li>

                    <!-- Geografis -->
                    <li>
                        <div class="timeline-image">
                            <img class="rounded-circle img-fluid" src="assets/img/about/3.png" alt="Geografis Desa" />
                        </div>
                        <div class="timeline-panel">
                            <div class="timeline-heading">
                                <h4>Geografis Desa</h4>
                            </div>
                            <div class="timeline-body">
                                <p class="text-muted">
                                    Desa Baosan Lor berada di Kecamatan Ngrayun dan terdiri dari <strong><?php echo $total_dusun; ?> dukuh</strong>, yaitu <strong><?php echo $teks_dusun; ?></strong>. Wilayah desa secara administratif berbatasan langsung dengan <strong><?php echo $geo['batas_utara']; ?></strong> di sebelah utara, <strong><?php echo $geo['batas_timur']; ?></strong> di sebelah timur, <strong><?php echo $geo['batas_selatan']; ?></strong> di sebelah selatan, dan <strong><?php echo $geo['batas_barat']; ?></strong> di sebelah barat.
                                </p>
                            </div>
                        </div>
                    </li>

                    <!-- Pemerintahan -->
                    <li class="timeline-inverted">
                        <div class="timeline-image">
                            <img class="rounded-circle img-fluid" src="assets/img/about/4.png" alt="Pemerintahan Desa" />
                        </div>
                        <div class="timeline-panel">
                            <div class="timeline-heading">
                                <h4>Pemerintahan Desa</h4>
                            </div>
                            <div class="timeline-body">
                                <p class="large text-muted">
                                    Pemerintahan Desa Baosan Lor dipimpin oleh Kepala Desa <strong><?php echo ucwords(strtolower($nama_kades)); ?></strong> bersama perangkat desa yang terdiri dari sekretaris desa, kepala urusan, kepala seksi, dan kepala dusun yang melayani kebutuhan masyarakat secara langsung.
                                </p>
                            </div>
                        </div>
                    </li>

                    <!-- Penutup -->
                    <li class="timeline-inverted">
                        <div class="timeline-image">
                            <h4>
                                Desa
                                <br />
                                Baosan
                                <br />
                                Lor
                            </h4>
                        </div>
                    </li>
                </ul>
            </div>
        </section>

        <!-- Geografis & Peta Desa Terintegrasi Papan Informasi -->
        <section class="page-section bg-light" id="geografis">
            <div class="container">
                <div class="text-center mb-5">
                    <h2 class="section-heading text-uppercase">Peta & Tata Letak Geografis</h2>
                    <h3 class="section-subheading text-muted">Informasi spasial resmi Desa Baosan Lor yang terintegrasi
                        dengan Papan Informasi Desa.</h3>
                </div>

                <div class="row justify-content-center">
                    <div class="col-lg-11">
                        <div class="card shadow-sm border-0 bg-white rounded-3 overflow-hidden">

                            <!-- BAGIAN ATAS: Gambar Peta Full Layout -->
                            <div class="p-3 bg-light border-bottom d-flex align-items-center justify-content-center" style="min-height: 500px;">
                                <img src="assets/img/PETA BAOSAN FIKS.png"
                                    alt="Peta Resmi Spasial Desa Baosan Lor"
                                    class="img-fluid rounded shadow-sm"
                                    style="max-height: 600px; width: 100%; object-fit: contain;">
                            </div>

                            <!-- BAGIAN BAWAH: Legenda, Batas, & Statistik Detail -->
                            <div class="card-body p-4 p-md-5">
                                <div class="row">

                                    <!-- Keterangan & Batas Wilayah -->
                                    <div class="col-md-7 mb-4 mb-md-0">
                                        <h4 class="fw-bold text-uppercase mb-3 text-dark" style="border-left: 4px solid #ffc800; padding-left: 10px; font-size: 1.2rem;">
                                            Legenda & Batas Administrasi
                                        </h4>
                                        <p class="text-muted small mb-4">
                                            Informasi spasial batas wilayah administratif Desa Baosan Lor, Kecamatan Ngrayun, Kabupaten Ponorogo.
                                        </p>

                                        <ul class="list-group list-group-flush text-muted small">
                                            <!-- 1. Utara Dinamis -->
                                            <li class="list-group-item d-flex justify-content-between align-items-center px-0 bg-transparent">
                                                <span><i class="fas fa-arrow-up text-primary me-2"></i> Sebelah Utara</span>
                                                <span class="fw-bold text-dark"><?php echo htmlspecialchars($geo['batas_utara']); ?></span>
                                            </li>

                                            <!-- 2. Timur Dinamis -->
                                            <li class="list-group-item d-flex justify-content-between align-items-center px-0 bg-transparent">
                                                <span><i class="fas fa-arrow-right text-primary me-2"></i> Sebelah Timur</span>
                                                <span class="fw-bold text-dark"><?php echo htmlspecialchars($geo['batas_timur']); ?></span>
                                            </li>

                                            <!-- 3. Selatan Dinamis -->
                                            <li class="list-group-item d-flex justify-content-between align-items-center px-0 bg-transparent">
                                                <span><i class="fas fa-arrow-down text-primary me-2"></i> Sebelah Selatan</span>
                                                <span class="fw-bold text-dark"><?php echo htmlspecialchars($geo['batas_selatan']); ?></span>
                                            </li>

                                            <!-- 4. Barat Dinamis -->
                                            <li class="list-group-item d-flex justify-content-between align-items-center px-0 bg-transparent">
                                                <span><i class="fas fa-arrow-left text-primary me-2"></i> Sebelah Barat</span>
                                                <span class="fw-bold text-dark"><?php echo htmlspecialchars($geo['batas_barat']); ?></span>
                                            </li>
                                        </ul>
                                    </div>

                                    <!-- Angka Statistik & Luas Lahan -->
                                    <div class="col-md-5 d-flex flex-column justify-content-between">
                                        <div>
                                            <h4 class="fw-bold text-uppercase mb-3 text-dark" style="border-left: 4px solid #1abc9c; padding-left: 10px; font-size: 1.2rem;">
                                                Cakupan Wilayah
                                            </h4>

                                            <div class="row text-center my-4">
                                                <div class="col-4 border-end">
                                                    <h3 class="fw-bold text-dark mb-0" style="font-size: 1.5rem;"><?php echo $statistik['jumlah_dusun']; ?></h3>
                                                    <span class="text-muted small text-uppercase" style="font-size: 10px; font-weight: 700;">Dusun</span>
                                                </div>
                                                <div class="col-4 border-end">
                                                    <h3 class="fw-bold text-dark mb-0" style="font-size: 1.5rem;"><?php echo $statistik['jumlah_rw']; ?></h3>
                                                    <span class="text-muted small text-uppercase" style="font-size: 10px; font-weight: 700;">RW</span>
                                                </div>
                                                <div class="col-4">
                                                    <h3 class="fw-bold text-dark mb-0" style="font-size: 1.5rem;"><?php echo $statistik['jumlah_rt']; ?></h3>
                                                    <span class="text-muted small text-uppercase" style="font-size: 10px; font-weight: 700;">RT</span>
                                                </div>
                                            </div>

                                            <div class="p-3 rounded bg-light border-start border-warning border-3 mt-2">
                                                <span class="d-block small text-muted text-uppercase fw-bold" style="font-size: 11px;">Estimasi Total Luas Wilayah:</span>
                                                <h4 class="fw-bold text-dark mb-0" style="font-size: 1.6rem;"><?php echo number_format($statistik['luas_wilayah'], 0, ',', '.'); ?> Ha</h4>
                                            </div>
                                        </div>

                                    </div>
                                </div>

                            </div>
                        </div>
                    </div>
                </div>
        </section>

        <!-- Berita Terbaru-->
        <section class="page-section" id="news" style="background-color: #f8f9fa;">
            <div class="container">
                <div class="text-center">
                    <h2 class="section-heading text-uppercase">Berita Terbaru</h2>
                    <h3 class="section-subheading text-muted">Informasi dan kegiatan terkini di Desa Baosan Lor.</h3>
                </div>
                <div class="row">
                    <?php
                    // Mengambil 3 berita terbaru berdasarkan tanggal input
                    $query = mysqli_query($koneksi, "SELECT * FROM berita ORDER BY tanggal DESC, id DESC LIMIT 3");

                    // Memeriksa apakah sudah ada berita di database
                    if (mysqli_num_rows($query) > 0) {
                        while ($row = mysqli_fetch_assoc($query)) {
                            // Membatasi tampilan isi berita agar tidak terlalu panjang di kartu beranda
                            $isi_potong = substr($row['isi'], 0, 150) . '...';

                            // Format tanggal Indonesia sederhana (YYYY-MM-DD -> DD-MM-YYYY)
                            $tanggal_id = date('d-m-Y', strtotime($row['tanggal']));
                    ?>
                            <!-- Item Berita Dinamis -->
                            <div class="col-lg-4 col-md-6 mb-4">
                                <div class="card h-100 border-0 shadow-sm">
                                    <!-- Menampilkan gambar dari database -->
                                    <img class="card-img-top" src="assets/img/news/<?php echo $row['gambar']; ?>" alt="Foto Kegiatan Desa" style="height: 220px; object-fit: cover;" onerror="this.src='https://via.placeholder.com/700x400?text=Foto+Berita'" />

                                    <div class="card-body p-4">
                                        <div class="small text-muted mb-2">
                                            <i class="far fa-calendar-alt me-1"></i> <?php echo $tanggal_id; ?>
                                        </div>
                                        <h5 class="card-title text-uppercase fw-bold text-dark"><?php echo $row['judul']; ?></h5>
                                        <p class="card-text text-muted"><?php echo $isi_potong; ?></p>
                                    </div>

                                    <div class="card-footer p-4 pt-0 bg-transparent border-top-0">
                                        <a class="btn btn-outline-primary btn-sm" href="detail_berita.php?id=<?php echo $row['id']; ?>">Baca Selengkapnya</a>
                                    </div>
                                </div>
                            </div>
                        <?php
                        }
                    } else {
                        ?>
                        <!-- Tampilan jika database masih kosong -->
                        <div class="col-12 text-center py-5">
                            <p class="text-muted italic">Belum ada berita atau kegiatan terbaru yang dipublikasikan.</p>
                        </div>
                    <?php } ?>
                </div>
            </div>
        </section>

        <!-- Statistik -->
        <section class="page-section bg-light" id="statistik" style="padding: 5rem 0;">
            <div class="container">
                <div class="text-center">
                    <h2 class="section-heading text-uppercase">Statistik & Kondisi Desa</h2>
                    <h3 class="section-subheading text-muted">Data dasar wilayah Desa Baosan Lor berdasarkan pemutakhiran profil terbaru.</h3>
                </div>

                <div class="row text-center mt-5">
                    <div class="col-md-4 mb-4 mb-md-0">
                        <span class="fa-stack fa-4x text-primary">
                            <i class="fas fa-circle fa-stack-2x"></i>
                            <i class="fas fa-map-marked-alt fa-stack-1x fa-inverse"></i>
                        </span>
                        <h4 class="my-3">Luas Wilayah</h4>
                        <p class="text-muted font-weight-bold" style="font-size: 1.5rem; color: #212529;">
                            <?php echo number_format($statistik['luas_wilayah'], 0, ',', '.'); ?> Ha
                        </p>
                        <p class="text-muted small">Didominasi dataran tinggi, kawasan hutan, dan area perkebunan yang subur.</p>
                    </div>

                    <div class="col-md-4 mb-4 mb-md-0">
                        <span class="fa-stack fa-4x text-primary">
                            <i class="fas fa-circle fa-stack-2x"></i>
                            <i class="fas fa-users fa-stack-1x fa-inverse"></i>
                        </span>
                        <h4 class="my-3">Jumlah Penduduk</h4>
                        <p class="text-muted font-weight-bold" style="font-size: 1.5rem; color: #212529;">
                            <?php echo number_format($statistik['jumlah_penduduk'], 0, ',', '.'); ?> Jiwa
                        </p>
                        <p class="text-muted small">Masyarakat agraris yang menjunjung tinggi gotong royong dan nilai budaya.</p>
                    </div>

                    <div class="col-md-4">
                        <span class="fa-stack fa-4x text-primary">
                            <i class="fas fa-circle fa-stack-2x"></i>
                            <i class="fas fa-home fa-stack-1x fa-inverse"></i>
                        </span>
                        <h4 class="my-3">Kepala Keluarga</h4>
                        <p class="text-muted font-weight-bold" style="font-size: 1.5rem; color: #212529;">
                            <?php echo number_format($statistik['jumlah_kk'], 0, ',', '.'); ?> KK
                        </p>
                        <p class="text-muted small">Tersebar di berbagai dukuh dengan pusat koordinasi pemerintahan yang solid.</p>
                    </div>
                </div>
            </div>
        </section>

        <!-- Potensi Desa Grid-->
        <section class="page-section bg-light" id="Potensi Desa">
            <div class="container">
                <div class="text-center">
                    <h2 class="section-heading text-uppercase">Potensi Desa</h2>
                    <h3 class="section-subheading text-muted">Pusat informasi dan pelayanan masyarakat Desa Baosan Lor.</h3>
                </div>
                <div class="row">
                    <!-- Item 1: Sektor Pertanian -->
                    <div class="col-lg-4 col-sm-6 mb-4">
                        <div class="portfolio-item">
                            <a class="portfolio-link" data-bs-toggle="modal" href="#portfolioModal1">
                                <div class="portfolio-hover">
                                    <div class="portfolio-hover-content"><i class="fas fa-eye fa-3x"></i></div>
                                </div>
                                <img class="img-fluid" src="assets/img/sektor pertanian.png" alt="Sektor Pertanian" style="width: 100%; height: 250px; object-fit: cover;" />
                            </a>
                            <!-- Item 1: Sektor Pertanian -->
                            <div class="portfolio-caption">
                                <div class="portfolio-caption-heading">Sektor Pertanian</div>
                                <div class="portfolio-caption-subheading text-muted">Mata Pencaharian Utama Masyarakat</div>
                            </div>
                        </div>
                    </div>

                    <!-- Item 2: Sumber Daya Alam -->
                    <div class="col-lg-4 col-sm-6 mb-4">
                        <div class="portfolio-item">
                            <a class="portfolio-link" data-bs-toggle="modal" href="#portfolioModal2">
                                <div class="portfolio-hover">
                                    <div class="portfolio-hover-content"><i class="fas fa-eye fa-3x"></i></div>
                                </div>
                                <img class="img-fluid" src="assets/img/sumber daya alam.png" alt="Sumber Daya Alam" style="width: 100%; height: 250px; object-fit: cover;" />
                            </a>
                            <!-- Item 2: Sumber Daya Alam -->
                            <div class="portfolio-caption">
                                <div class="portfolio-caption-heading">Sumber Daya Alam</div>
                                <div class="portfolio-caption-subheading text-muted">Potensi Lahan dan Perkebunan Desa</div>
                            </div>
                        </div>
                    </div>

                    <!-- Item 3: Sarana dan Prasarana Desa -->
                    <div class="col-lg-4 col-sm-6 mb-4">
                        <div class="portfolio-item">
                            <a class="portfolio-link" data-bs-toggle="modal" href="#portfolioModal3">
                                <div class="portfolio-hover">
                                    <div class="portfolio-hover-content"><i class="fas fa-eye fa-3x"></i></div>
                                </div>
                                <img class="img-fluid" src="assets/img/sarana dan prasarana.png" alt="Sarana dan Prasarana Desa" style="width: 100%; height: 250px; object-fit: cover;" />
                            </a>
                            <!-- Item 3: Sarana dan Prasarana Desa -->
                            <div class="portfolio-caption">
                                <div class="portfolio-caption-heading">Sarana & Prasarana</div>
                                <div class="portfolio-caption-subheading text-muted">Pendukung Kemajuan Desa</div>
                            </div>
                        </div>
                    </div>

                    <!-- Potensi Desa Modals-->
                    <!-- Potensi Desa item 1 modal popup (Sektor Pertanian) -->
                    <div class="portfolio-modal modal fade" id="portfolioModal1" tabindex="-1" role="dialog" aria-hidden="true">
                        <div class="modal-dialog">
                            <div class="modal-content">
                                <div class="close-modal" data-bs-dismiss="modal"><img src="assets/img/close-icon.svg" alt="Close modal" /></div>
                                <div class="container">
                                    <div class="row justify-content-center">
                                        <div class="col-lg-8">
                                            <div class="modal-body">
                                                <h2 class="text-uppercase">Potensi Sektor Pertanian</h2>
                                                <p class="item-intro text-muted">Penopang utama perekonomian masyarakat Desa Baosan Lor.</p>

                                                <img class="img-fluid d-block mx-auto" src="assets/img/sektor pertanian.png" alt="Sektor Pertanian" />

                                                <p>
                                                    Pertanian merupakan sektor ekonomi utama di Desa Baosan Lor.
                                                    Sebagian besar penduduk bekerja sebagai petani sehingga sektor ini menjadi tulang punggung
                                                    kehidupan masyarakat. Kondisi alam yang mendukung serta lahan yang luas menjadikan pertanian
                                                    sebagai potensi unggulan yang terus dikembangkan untuk meningkatkan kesejahteraan warga.
                                                </p>

                                                <ul class="list-inline">
                                                    <li><strong>Mata Pencaharian Dominan:</strong> Petani</li>
                                                    <li><strong>Kategori:</strong> Pertanian dan Perkebunan</li>
                                                </ul>
                                                <button class="btn btn-primary btn-xl text-uppercase" data-bs-dismiss="modal" type="button">
                                                    <i class="fas fa-xmark me-1"></i>
                                                    Tutup Detail
                                                </button>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Potensi Desa item 2 modal popup (Sumber Daya Alam) -->
                    <div class="portfolio-modal modal fade" id="portfolioModal2" tabindex="-1" role="dialog" aria-hidden="true">
                        <div class="modal-dialog">
                            <div class="modal-content">
                                <div class="close-modal" data-bs-dismiss="modal"><img src="assets/img/close-icon.svg" alt="Close modal" /></div>
                                <div class="container">
                                    <div class="row justify-content-center">
                                        <div class="col-lg-8">
                                            <div class="modal-body">
                                                <h2 class="text-uppercase">Potensi Sumber Daya Alam</h2>
                                                <p class="item-intro text-muted">Pemanfaatan lahan dan kekayaan alam desa.</p>

                                                <img class="img-fluid d-block mx-auto" src="assets/img/sumber daya alam.png" alt="Sumber Daya Alam" />

                                                <p>
                                                    Desa Baosan Lor memiliki sumber daya alam yang mendukung pengembangan sektor pertanian
                                                    dan perkebunan. Kondisi geografis yang berada di wilayah pegunungan serta iklim yang
                                                    mendukung memberikan peluang besar bagi masyarakat untuk mengembangkan berbagai komoditas
                                                    pertanian sebagai sumber penghasilan dan penggerak ekonomi desa.
                                                </p>

                                                <ul class="list-inline">
                                                    <li><strong>Potensi:</strong> Lahan Pertanian dan Perkebunan</li>
                                                    <li><strong>Kategori:</strong> Sumber Daya Alam</li>
                                                </ul>
                                                <button class="btn btn-primary btn-xl text-uppercase" data-bs-dismiss="modal" type="button">
                                                    <i class="fas fa-xmark me-1"></i>
                                                    Tutup Detail
                                                </button>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Potensi Desa item 3 modal popup (Sarana dan Prasarana Desa) -->
                    <div class="portfolio-modal modal fade" id="portfolioModal3" tabindex="-1" role="dialog" aria-hidden="true">
                        <div class="modal-dialog">
                            <div class="modal-content">
                                <div class="close-modal" data-bs-dismiss="modal"><img src="assets/img/close-icon.svg" alt="Close modal" /></div>
                                <div class="container">
                                    <div class="row justify-content-center">
                                        <div class="col-lg-8">
                                            <div class="modal-body">
                                                <h2 class="text-uppercase">Sarana dan Prasarana Desa</h2>
                                                <p class="item-intro text-muted">Pendukung pelayanan dan kualitas hidup masyarakat.</p>

                                                <img class="img-fluid d-block mx-auto" src="assets/img/sarana dan prasarana.png" alt="Sarana dan Prasarana" />

                                                <p>
                                                    Desa Baosan Lor didukung oleh berbagai sarana dan prasarana yang menunjang aktivitas
                                                    masyarakat, mulai dari fasilitas pendidikan, kesehatan, tempat ibadah, lapangan olahraga,
                                                    hingga sarana wisata. Keberadaan fasilitas tersebut menjadi modal penting dalam mendukung
                                                    pembangunan desa dan meningkatkan kualitas pelayanan kepada masyarakat.
                                                </p>

                                                <ul class="list-inline">
                                                    <li><strong>Fasilitas:</strong> Pendidikan, Kesehatan, Olahraga, dan Wisata</li>
                                                    <li><strong>Kategori:</strong> Sarana dan Prasarana Desa</li>
                                                </ul>
                                                <button class="btn btn-primary btn-xl text-uppercase" data-bs-dismiss="modal" type="button">
                                                    <i class="fas fa-xmark me-1"></i>
                                                    Tutup Detail
                                                </button>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                </div>
        </section>

        <!-- Pemerintahan Desa -->
        <section class="page-section bg-light" id="Pemerintahan Desa">
            <div class="container">
                <div class="text-center mb-4">
                    <h2 class="section-heading text-uppercase">Pemerintah Desa</h2>
                    <h3 class="section-subheading text-muted">Pusat informasi dan pelayanan masyarakat Desa Baosan Lor.</h3>
                </div>

                <div class="row g-4 justify-content-center">
                    <?php
                    // Memastikan koneksi terhubung, panggil data kategori pimpinan dan kasi_kaur saja untuk beranda
                    $query_pemdes = mysqli_query($koneksi, "SELECT * FROM tb_aparatur WHERE kategori IN ('pimpinan', 'kasi_kaur') ORDER BY no_urut ASC");
                    while ($row = mysqli_fetch_assoc($query_pemdes)) :
                        // Logika penentuan icon otomatis berdasarkan kata kunci jabatan
                        $icon = "fa-user";
                        $jabatan_lc = strtolower($row['jabatan']);
                        if (strpos($jabatan_lc, 'kepala') !== false) $icon = "fa-user-tie";
                        elseif (strpos($jabatan_lc, 'keuangan') !== false) $icon = "fa-coins";
                        elseif (strpos($jabatan_lc, 'perencanaan') !== false) $icon = "fa-file-alt";
                        elseif (strpos($jabatan_lc, 'tata usaha') !== false) $icon = "fa-folder-open";
                        elseif (strpos($jabatan_lc, 'kesejahteraan') !== false || strpos($jabatan_lc, 'kesra') !== false) $icon = "fa-hands-helping";
                        elseif (strpos($jabatan_lc, 'pemerintahan') !== false) $icon = "fa-landmark";
                        elseif (strpos($jabatan_lc, 'pelayanan') !== false) $icon = "fa-concierge-bell";
                    ?>
                        <div class="col-md-3 col-sm-6">
                            <div class="card border-0 shadow-sm h-100 text-center">
                                <div class="card-body py-4">
                                    <i class="fas <?php echo $icon; ?> fa-3x text-primary mb-3"></i>
                                    <h5 class="card-title fw-bold text-dark text-uppercase" style="font-size: 1rem;"><?php echo htmlspecialchars($row['nama']); ?></h5>
                                    <p class="text-muted small mb-0"><?php echo htmlspecialchars($row['jabatan'/*typo dari asal, gunakan kolom asli*/] ? $row['jabatan'] : $row['jabatan']); ?></p>
                                </div>
                            </div>
                        </div>
                    <?php endwhile; ?>
                </div>

                <div class="row mt-5">
                    <div class="col-lg-8 mx-auto text-center">
                        <p class="large text-muted">
                            Ponsel Desa Baosan Lor berkomitmen memberikan pelayanan terbaik kepada masyarakat melalui tata kelola pemerintahan yang transparan, akuntabel, dan berorientasi pada pembangunan desa yang berkelanjutan.
                        </p>
                    </div>
                </div>
            </div>
        </section>

        <!-- sponsor -->
        <div class="py-5 bg-light">
            <div class="container">
                <div class="text-center mb-4">
                    <h3 class="section-heading">Didukung Oleh</h3>
                </div>

                <div class="row justify-content-center align-items-center g-4">
                    <?php while ($sp = mysqli_fetch_assoc($query_sponsor)) : ?>
                        <div class="col-md-4 col-sm-6 text-center">
                            <a href="<?php echo htmlspecialchars($sp['link_url']); ?>" target="_blank" rel="noopener noreferrer">
                                <img class="img-fluid img-brand shadow-sm p-2 bg-white rounded"
                                    src="assets/img/logos/<?php echo htmlspecialchars($sp['logo']); ?>"
                                    alt="<?php echo htmlspecialchars($sp['nama_sponsor']); ?>"
                                    style="height: auto; max-height: 100px; max-width: 200px; width: 100%; object-fit: scale-down;"
                                    onerror="this.src='https://via.placeholder.com/200x100?text=Logo+Sponsor'">
                            </a>
                        </div>
                    <?php endwhile; ?>
                </div>
            </div>
        </div>
    <?php endif; ?>

    <!-- Hubungi Kami-->
    <section class="page-section" id="Hubungi Kami">
        <div class="container">
            <div class="text-center">
                <h2 class="section-heading text-uppercase">Hubungi Kami</h2>
                <h3 class="section-subheading text-muted">
                    Informasi kontak dan lokasi Kantor Desa Baosan Lor.
                </h3>
            </div>

            <div class="row g-5">

                <!-- Informasi Kontak -->
                <div class="col-lg-5">

                    <div class="card border-0 shadow-sm mb-4">
                        <div class="card-body p-4">
                            <h4 class="mb-4">Informasi Kontak</h4>

                            <div class="d-flex mb-4">
                                <i class="fas fa-map-marker-alt fa-2x text-primary me-3"></i>
                                <div>
                                    <h6 class="mb-1">Alamat</h6>
                                    <p class="text-muted mb-0">
                                        Kantor Desa Baosan Lor, Kecamatan Ngrayun,
                                        Kabupaten Ponorogo, Jawa Timur
                                    </p>
                                </div>
                            </div>

                            <div class="d-flex mb-4">
                                <i class="fas fa-envelope fa-2x text-primary me-3"></i>
                                <div>
                                    <h6 class="mb-1">Email</h6>
                                    <p class="text-muted mb-0">
                                        baosanlor.06@gmail.com
                                    </p>
                                </div>
                            </div>

                            <div class="d-flex">
                                <i class="fas fa-clock fa-2x text-primary me-3"></i>
                                <div>
                                    <h6 class="mb-1">Jam Pelayanan</h6>
                                    <p class="text-muted mb-0">
                                        Senin - Jumat<br>
                                        08.00 - 15.00 WIB
                                    </p>
                                </div>
                            </div>

                        </div>
                    </div>

                </div>

                <!-- Maps -->
                <div class="col-lg-7 col-md-6 col-12">
                    <div class="card border-0 shadow-sm overflow-hidden h-100">
                        <div class="card-body p-0" style="min-height: 300px; height: 100%;">
                            <iframe src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d63200.651854305885!2d111.38074453661885!3d-8.097327884284706!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x2e796da69c6d1639%3A0x2990621cf31757ad!2sBaosan%20Lor%2C%20Ngrayun%2C%20Ponorogo%20Regency%2C%20East%20Java!5e0!3m2!1sen!2sid!4v1781948385080!5m2!1sen!2sid"
                                width="600"
                                height="450"
                                style="border:0;"
                                allowfullscreen=""
                                loading="lazy"
                                referrerpolicy="no-referrer-when-downgrade">
                            </iframe>
                        </div>
                    </div>
                </div>

            </div>
        </div>
    </section>

    <!-- Footer Bagian Atas: Informasi & Akses Navigasi -->
    <footer class="bg-dark text-white pt-5 pb-4 border-top border-secondary" style="font-size: 0.85rem;">
        <div class="container">
            <div class="row g-4">

                <!-- Kolom 1: Profil Ringkas Pemerintah Desa -->
                <div class="col-lg-4 col-md-6">
                    <h5 class="text-uppercase fw-bold mb-3 text-warning" style="font-size: 1rem; letter-spacing: 0.5px;">
                        <img src="assets/img/logos/Lambang_Kabupaten_Ponorogo_1969.png" alt="Logo Ponorogo" style="height: 30px; width: auto; margin-right: 8px;">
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
                        <li><a href="profile_down/sejarah_visimisi.php" class="text-muted text-decoration-none hover-warning"><i class="fas fa-chevron-right me-1 text-xs"></i> Sejarah & Visi Misi</a></li>
                        <li><a href="profile_down/demografis_geografis.php" class="text-muted text-decoration-none hover-warning"><i class="fas fa-chevron-right me-1 text-xs"></i> Geografis & Demografi</a></li>
                        <li><a href="#geografis" class="text-muted text-decoration-none hover-warning"><i class="fas fa-chevron-right me-1 text-xs"></i> Peta Wilayah</a></li>
                        <li><a href="pemerintah_down/lembaga.php" class="text-muted text-decoration-none hover-warning"><i class="fas fa-chevron-right me-1 text-xs"></i> Lembaga Desa</a></li>
                    </ul>
                </div>

                <!-- Kolom 3: Tautan Informasi Publik -->
                <div class="col-lg-2 col-md-6">
                    <h5 class="text-uppercase fw-bold mb-3 text-white" style="font-size: 0.9rem; letter-spacing: 0.5px; border-bottom: 2px solid #1abc9c; padding-bottom: 5px; display: inline-block;">
                        Keterbukaan
                    </h5>
                    <ul class="list-unstyled d-flex flex-column gap-2 text-muted small">
                        <li><a href="#news" class="text-muted text-decoration-none"><i class="fas fa-chevron-right me-1 text-xs"></i> Berita Kegiatan</a></li>
                        <li><a href="sarana_down/prasarana_fasilitas.php" class="text-muted text-decoration-none"><i class="fas fa-chevron-right me-1 text-xs"></i> Sarana & Prasarana</a></li>
                        <li><a href="keuangan_down/keuangan_aset.php" class="text-muted text-decoration-none"><i class="fas fa-chevron-right me-1 text-xs"></i> Transparansi Dana</a></li>
                        <li><a href="potensi_down/potensi_ekonomi.php" class="text-muted text-decoration-none"><i class="fas fa-chevron-right me-1 text-xs"></i> Potensi Ekonomi</a></li>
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

    <!-- Footer Bagian Bawah: Hak Cipta & Gerbang Masuk Admin -->
    <footer class="footer py-3 bg-black text-muted" style="font-size: 0.75rem;">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-lg-6 text-lg-start text-center text-secondary">
                    Copyright &copy; Baosan Lor Profil Website
                </div>
                <div class="col-lg-6 text-lg-end text-center mt-2 mt-lg-0">
                    <!-- Tautan Utama Menuju Dashboard Form Admin -->
                    <a class="text-secondary text-decoration-none me-3 fw-bold login-admin-link" href="login.php">
                        <i class="fas fa-user-shield text-warning me-1"></i> Panel Operator Desa
                    </a>
                    <a class="text-secondary text-decoration-none" href="#!">Ketentuan Layanan</a>
                </div>
            </div>
        </div>
    </footer>

    <!-- Bootstrap core JS-->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.2.3/dist/js/bootstrap.bundle.min.js"></script>
    <!-- Core theme JS-->
    <script src="js/scripts.js"></script>
    <!-- * * * * * * * * * * * * * * * * * * * * * * * * * * * * * * * * * * * * * * * *-->
    <!-- * *                               SB Forms JS                               * *-->
    <!-- * * Activate your form at https://startbootstrap.com/solution/contact-forms * *-->
    <!-- * * * * * * * * * * * * * * * * * * * * * * * * * * * * * * * * * * * * * * * *-->
    <script src="https://cdn.startbootstrap.com/sb-forms-latest.js"></script>
    </body>

    </html>