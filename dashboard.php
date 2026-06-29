<?php
session_start();
// Jika tidak ada session login aktif, tendang kembali ke halaman login.php
if (!isset($_SESSION['login'])) {
    header("Location: login.php");
    exit;
}
include 'koneksi.php';

/** @var mysqli $koneksi */

// Proses Hapus Berita jika tombol hapus diklik
if (isset($_GET['aksi']) && $_GET['aksi'] == 'hapus') {
    $id = mysqli_real_escape_string($koneksi, $_GET['id']);

    // Ambil nama gambar terlebih dahulu untuk dihapus dari server
    $cari_gambar = mysqli_query($koneksi, "SELECT gambar FROM berita WHERE id = '$id'");
    $data_gambar = mysqli_fetch_assoc($cari_gambar);

    // Jika gambarnya ada dan bukan gambar default, hapus filenya
    if ($data_gambar && $data_gambar['gambar'] != 'default.jpg') {
        $path = 'assets/img/news/' . $data_gambar['gambar'];
        if (file_exists($path)) {
            unlink($path);
        }
    }

    // Hapus data dari database
    $hapus = mysqli_query($koneksi, "DELETE FROM berita WHERE id = '$id'");
    if ($hapus) {
        echo "<script>alert('Berita berhasil dihapus!'); window.location='dashboard.php';</script>";
    } else {
        echo "<script>alert('Gagal menghapus berita.');</script>";
    }
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no" />
    <title>Dashboard Admin - Desa Baosan Lor</title>
    <link href="https://fonts.googleapis.com/css?family=Montserrat:400,600,700" rel="stylesheet" type="text/css" />
    <link href="css/styles.css" rel="stylesheet" />
    <script src="https://use.fontawesome.com/releases/v6.3.0/js/all.js" crossorigin="anonymous"></script>
    <style>
        body {
            background-color: #f4f6f9;
            font-family: 'Montserrat', sans-serif;
        }

        .admin-header {
            background: linear-gradient(135deg, #212529 0%, #343a40 100%);
            color: #fff;
            padding: 1.5rem 0;
            border-bottom: 4px solid #ffc800;
        }

        .sidebar-menu .list-group-item {
            border: none;
            padding: 0.85rem 1.2rem;
            font-size: 0.85rem;
            font-weight: 600;
            color: #495057;
            transition: all 0.2s ease;
            border-radius: 6px mb-1;
            margin-bottom: 3px;
        }

        .sidebar-menu .list-group-item:hover {
            background-color: #e9ecef;
            color: #212529;
            padding-left: 1.5rem;
        }

        .sidebar-menu .list-group-item.active {
            background-color: #212529;
            color: #ffc800;
            border-left: 4px solid #ffc800;
            border-radius: 6px;
            padding-left: 1.5rem;
        }

        .btn-primary {
            background-color: #ffc800;
            border-color: #ffc800;
            color: #212529;
            font-weight: 700;
        }

        .btn-primary:hover {
            background-color: #d9aa00;
            border-color: #d9aa00;
            color: #212529;
        }

        .table img {
            border-radius: 6px;
            object-fit: cover;
            box-shadow: 0 2px 4px rgba(0,0,0,0.08);
        }
        
        .card {
            border-radius: 10px;
        }
    </style>
</head>

<body>

    <header class="admin-header shadow-sm mb-4">
        <div class="container">
            <div class="d-flex flex-column flex-md-row justify-content-between align-items-center">
                <div class="text-center text-md-start mb-3 mb-md-0">
                    <h1 class="text-uppercase fw-bold mb-0" style="color: #ffc800; font-size: 1.6rem; letter-spacing: 0.5px;">
                        <i class="fas fa-user-shield me-2"></i>Panel Utama Admin
                    </h1>
                    <p class="mb-0 text-muted small" style="font-size: 0.8rem;">Manajemen Informasi Konten Desa Baosan Lor</p>
                </div>
                <div class="d-flex gap-2">
                    <a href="index.php" target="_blank" class="btn btn-outline-light btn-sm text-uppercase fw-bold px-3">
                        <i class="fas fa-external-link-alt me-1"></i> Lihat Web
                    </a>
                    <a href="logout.php" class="btn btn-danger btn-sm text-uppercase fw-bold px-3" onclick="return confirm('Yakin ingin keluar dari panel admin?')">
                        <i class="fas fa-sign-out-alt me-1"></i> Keluar
                    </a>
                </div>
            </div>
        </div>
    </header>

    <div class="container mb-5">
        <div class="row g-4">
            
            <div class="col-lg-3 col-md-4">
                <div class="card shadow-sm border-0 p-3 bg-white mb-4">
                    <div class="d-flex align-items-center mb-3 pb-2 border-bottom">
                        <div class="bg-dark rounded-circle p-2 text-center text-warning me-2" style="width: 35px; height: 35px; line-height: 20px;">
                            <i class="fas fa-bars"></i>
                        </div>
                        <span class="small fw-bold text-uppercase text-secondary" style="letter-spacing: 0.5px;">Menu Navigasi CMS</span>
                    </div>
                    <div class="list-group sidebar-menu">
                        <?php $current_page = isset($_GET['page']) ? $_GET['page'] : 'berita'; ?>
                        
                        <a href="dashboard.php?page=berita" class="list-group-item list-group-item-action <?php echo ($current_page == 'berita') ? 'active' : ''; ?>">
                            <i class="fas fa-newspaper me-2" style="width: 20px;"></i> Kelola Berita Desa
                        </a>
                        <a href="dashboard.php?page=informasi" class="list-group-item list-group-item-action <?php echo ($current_page == 'informasi') ? 'active' : ''; ?>">
                            <i class="fas fa-info-circle me-2" style="width: 20px;"></i> Edit Informasi Umum
                        </a>
                        <a href="dashboard.php?page=statistik" class="list-group-item list-group-item-action <?php echo ($current_page == 'statistik') ? 'active' : ''; ?>">
                            <i class="fas fa-chart-bar me-2" style="width: 20px;"></i> Edit Angka Statistik
                        </a>
                        <a href="dashboard.php?page=aparatur" class="list-group-item list-group-item-action <?php echo ($current_page == 'aparatur') ? 'active' : ''; ?>">
                            <i class="fas fa-users me-2" style="width: 20px;"></i> Kelola Aparatur Desa
                        </a>
                        <a href="dashboard.php?page=geografis" class="list-group-item list-group-item-action <?php echo ($current_page == 'geografis') ? 'active' : ''; ?>">
                            <i class="fas fa-map-marked-alt me-2" style="width: 20px;"></i> Edit Batas Geografis
                        </a>
                        <a href="dashboard.php?page=demografi" class="list-group-item list-group-item-action <?php echo ($current_page == 'demografi') ? 'active' : ''; ?>">
                            <i class="fas fa-users-cog me-2" style="width: 20px;"></i> Rincian Demografi
                        </a>
                        <a href="dashboard.php?page=lembaga" class="list-group-item list-group-item-action <?php echo ($current_page == 'lembaga') ? 'active' : ''; ?>">
                            <i class="fas fa-sitemap me-2" style="width: 20px;"></i> Kepengurusan Lembaga
                        </a>
                        <a href="dashboard.php?page=sponsor" class="list-group-item list-group-item-action <?php echo ($current_page == 'sponsor') ? 'active' : ''; ?>">
                            <i class="fas fa-handshake me-2" style="width: 20px;"></i> Kelola Sponsor Desa
                        </a>
                    </div>
                </div>
            </div>

            <div class="col-lg-9 col-md-8">
                <div class="card shadow-sm border-0 p-4 bg-white mb-4">
                    <?php
                    switch ($current_page) {
                        case 'informasi':
                            include 'admin/form_informasi.php';
                            break;
                        case 'statistik':
                            include 'admin/form_statistik.php';
                            break;
                        case 'aparatur':
                            include 'admin/crud_aparatur.php';
                            break;
                        case 'geografis':
                            include 'admin/form_geografis.php';
                            break;
                        case 'demografi':
                            include 'admin/form_demografi.php';
                            break;
                        case 'lembaga':
                            include 'admin/crud_lembaga.php';
                            break;
                        case 'sponsor':
                            include 'admin/crud_sponsor.php';
                            break;
                        default:
                            include 'admin/tambah_berita.php';
                            break;
                    }
                    ?>
                </div>

                <?php if ($current_page == 'berita' && !isset($_GET['aksi'])) : ?>
                    <div class="card shadow-sm border-0 bg-white p-4">
                        <div class="d-flex justify-content-between align-items-center mb-4 border-bottom pb-2">
                            <h4 class="fw-bold mb-0 text-dark text-uppercase" style="font-size: 1.1rem;">
                                <i class="fas fa-list text-warning me-2"></i>Daftar Postingan Berita Desa
                            </h4>
                        </div>

                        <div class="table-responsive">
                            <table class="table table-hover align-middle bg-transparent small">
                                <thead class="table-dark text-uppercase" style="font-size: 11px;">
                                    <tr>
                                        <th style="width: 5%;">No</th>
                                        <th style="width: 15%;">Foto</th>
                                        <th style="width: 20%;">Tanggal Rilis</th>
                                        <th style="width: 45%;">Judul Berita</th>
                                        <th style="width: 15%;" class="text-center">Aksi</th>
                                    </tr>
                                </thead>
                                <tbody class="text-secondary">
                                    <?php
                                    $no = 1;
                                    $query = mysqli_query($koneksi, "SELECT * FROM berita ORDER BY tanggal DESC, id DESC");

                                    if (mysqli_num_rows($query) > 0) {
                                        while ($row = mysqli_fetch_assoc($query)) {
                                            $tanggal_id = date('d-m-Y', strtotime($row['tanggal']));
                                    ?>
                                            <tr>
                                                <td class="fw-bold"><?php echo $no++; ?></td>
                                                <td>
                                                    <img src="assets/img/news/<?php echo $row['gambar']; ?>" width="70" height="45" alt="Thumbnail" onerror="this.src='https://via.placeholder.com/80x50?text=No+Img'">
                                                </td>
                                                <td class="small"><i class="far fa-calendar-alt me-1 text-muted"></i> <?php echo $tanggal_id; ?></td>
                                                <td class="fw-bold text-dark text-uppercase" style="font-size: 0.8rem;"><?php echo htmlspecialchars($row['judul']); ?></td>
                                                <td class="text-center">
                                                    <a href="dashboard.php?page=berita&aksi=edit&id=<?php echo $row['id']; ?>" class="btn btn-warning btn-sm p-1 px-2 me-1" title="Edit Postingan">
                                                        <i class="fas fa-edit"></i>
                                                    </a>
                                                    <a href="dashboard.php?aksi=hapus&id=<?php echo $row['id']; ?>" class="btn btn-danger btn-sm p-1 px-2" onclick="return confirm('Apakah Anda yakin ingin menghapus berita ini?')" title="Hapus Postingan">
                                                        <i class="fas fa-trash-alt"></i>
                                                    </a>
                                                </td>
                                            </tr>
                                        <?php
                                        }
                                    } else {
                                        ?>
                                        <tr>
                                            <td colspan="5" class="text-center py-4 text-muted italic">Belum ada berita yang dipublikasikan. Silakan gunakan form di atas untuk menulis berita.</td>
                                        </tr>
                                    <?php } ?>
                                </tbody>
                            </table>
                        </div>
                    </div>
                <?php endif; ?>

            </div>
            
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.2.3/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>