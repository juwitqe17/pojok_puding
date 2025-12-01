<?php
include 'koneksi.php'; 

if (!isset($koneksi) || $koneksi->connect_error) {
    die("Koneksi gagal: Cek file koneksi.php Anda.");
}

$sql = "SELECT id, nama, rasa, harga, stok, deskripsi, gambar FROM puding ORDER BY nama ASC";
$result = $koneksi->query($sql);

$menu_puding = [];
if ($result && $result->num_rows > 0) {
    while($row = $result->fetch_assoc()) {
        $menu_puding[] = $row;
    }
}
$koneksi->close(); 

function get_stok_badge($stok) {
    $stok_int = (int)$stok;
    
    if ($stok_int >= 15) {
        $badge_class = 'bg-success'; 
        $status_text = 'Tersedia (' . $stok_int . ')';
    } elseif ($stok_int >= 1 && $stok_int <= 14) {
        $badge_class = 'bg-warning text-dark';
        $status_text = 'Terbatas (' . $stok_int . ')';
    } else { 
        $badge_class = 'bg-danger';
        $status_text = 'Habis (0)';
    }
    
    return "<span class='badge {$badge_class} fw-bold'>" . $status_text . "</span>";
}

function format_rupiah($angka) {
    return 'Rp ' . number_format($angka, 0, ',', '.');
}

?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pojok Puding | Data Menu CRUD</title>

    <!-- Bootstrap 5 -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" 
              rel="stylesheet">
    
    <!-- Bootstrap Icons -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">

    <style>
        :root {
            --color-primary: #3b4d3b;      /* Hijau Tua */
            --color-accent: #FCB53B;      /* Kuning Cerah */
            --color-secondary: #FFE797;    /* Kuning Pucat */
            --color-contrast: #A72703;     /* Cokelat Merah (untuk tombol Hapus) */
            --color-light: #f9fdf9;        /* Hampir Putih */
            --color-background: #e9ecef;
            --font-family: system-ui, -apple-system, "Segoe UI", Roboto, "Helvetica Neue", "Noto Sans", "Liberation Sans", Arial, sans-serif, "Apple Color Emoji", "Segoe UI Emoji", "Segoe UI Symbol", "Noto Color Emoji";
        }

        body {
            background-color: var(--color-background);
            font-family: var(--font-family);
        }

        .navbar-puding-kustom, .footer-puding-kustom { 
            background-color: var(--color-primary) !important; 
        }
        .navbar-puding-kustom .navbar-brand { 
            color: var(--color-light) !important; 
        }
        .footer-puding-kustom { color: var(--color-light); }
        .footer-puding-kustom a { color: var(--color-light) !important; transition: color 0.3s; }
        .footer-puding-kustom a:hover { color: var(--color-accent) !important; }

        h2 {
            color: var(--color-primary);
            font-weight: 800; 
            padding-bottom: 10px;
            border-bottom: 4px solid var(--color-accent); 
            display: inline-block;
            margin-bottom: 0 !important;
        }

        #btn-tambah { 
            background-color: var(--color-accent); 
            color: #333; /* Teks gelap di atas kuning cerah */
            border-color: var(--color-accent); 
            font-weight: 700;
            padding: 8px 15px;
            border-radius: 8px;
            transition: all 0.3s;
        }
        #btn-tambah:hover { 
            background-color: #fca71a; /* Kuning sedikit lebih muda */
            border-color: #fca71a; 
            transform: translateY(-1px);
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.15);
        }
        
        .btn-outline-custom {
            color: #6c757d; 
            border-color: #6c757d;
            transition: all 0.3s;
        }
        .btn-outline-custom:hover {
            background-color: #6c757d;
            color: #7fa390ff !important;
        }
        .btn-outline-custom a {
            color: inherit !important;
            text-decoration: none;
        }
        .btn-outline-success {
            color: inherit;
            border-color: inherit;
        }


        /* Styling Tabel Utama */
        .table {
            background-color: #fff;
            border-radius: 12px;
            overflow: hidden;
            box-shadow: 0 5px 20px rgba(0, 0, 0, 0.1); 
        }
        .thead-custom { 
            background-color: var(--color-primary) !important; 
            color: var(--color-light); 
        }
        .thead-custom th {
            border: none;
            padding: 15px 10px;
        }
        .table-hover tbody tr:hover {
            background-color: #f1f1f1 !important; 
        }
        .table td {
            vertical-align: middle;
            padding: 12px 10px;
        }
        
        /* Gambar */
        .table img {
            border: 2px solid #ddd;
            padding: 2px;
            border-radius: 5px;
            max-height: 100px;
            object-fit: cover;
        }

        /* Badge Stok (Mapping ke Bootstrap classes dengan warna kustom) */
        /* bg-success -> Hijau Tua (Primary) */
        .badge.bg-success { background-color: var(--color-primary) !important; } 
        /* bg-warning -> Kuning Cerah (Accent) */
        .badge.bg-warning { background-color: var(--color-accent) !important; } 
        /* bg-danger -> Cokelat Merah (Contrast) */
        .badge.bg-danger { background-color: var(--color-contrast) !important; } 
        
        .badge {
            font-size: 0.85em;
            padding: 0.4em 0.8em;
            border-radius: 0.5rem; /* Kotak sedikit membulat */
            min-width: 90px;
            text-align: center;
        }
        
        /* Tombol Aksi */
        /* Tombol Edit menggunakan Primary (Hijau Tua) */
        .btn-edit-custom {
            background-color: var(--color-primary); 
            border-color: var(--color-primary);
            color: white; 
            font-weight: 600;
            transition: all 0.3s;
        }
        .btn-edit-custom:hover {
            background-color: #2a578a; /* Warna sedikit lebih gelap */
            border-color: #2a578a;
            color: white;
            box-shadow: 0 2px 5px rgba(59, 77, 59, 0.4); 
        }

        /* Tombol Hapus menggunakan Danger (Cokelat Merah) */
        .btn-danger {
            background-color: var(--color-contrast); 
            border-color: var(--color-contrast);
            transition: all 0.3s;
            color: white; 
            font-weight: 600;
        }
        .btn-danger:hover {
            background-color: #8c2202; 
            border-color: #8c2202;
        }
        
        /* Responsive adjustments */
        @media (max-width: 767.98px) {
            h2 {
                text-align: center;
                border-bottom: none;
            }
            .d-flex.justify-content-between.align-items-center.mb-4 {
                flex-direction: column;
                align-items: center !important;
            }
            .d-flex.justify-content-between.align-items-center.mb-4 > * {
                margin-bottom: 15px;
            }
        }
    </style>
</head>

<body class="admin-page">
    <div style="padding-top: 60px;">
        <?php include 'includes/navbar.php' ?>
    </div>
    
    <div class="container my-5">
        <br>
        <div class="d-flex flex-column flex-md-row justify-content-between align-items-center my-4 mt-4 mb-5">
            <!-- Tombol Kembali ke Beranda -->
            <button type="button" class="btn btn-outline-custom order-md-1">
                <a href="/pojok_puding/index.php#beranda">
                    <i class="bi bi-house-door-fill me-1"></i> Kembali ke Beranda
                </a>
            </button>
            
            <!-- Judul Halaman -->
            <h2 class="text-center my-5 my-md-0 order-md-2">Data Menu Puding</h2>
            
            <!-- Tombol Tambah Menu -->
            <a href="create.php" class="btn btn-sm order-md-3" id="btn-tambah">
                <i class="bi bi-plus-circle-fill me-1"></i> Tambah Puding Baru
            </a>
        </div>
        
        <div class="table-responsive">
            <table class="table table-striped table-hover" id="tabel-menu">
                <thead class="thead-custom">
                    <tr>
                        <th scope="col" style="width: 38%;">Nama Puding</th> 
                        <th scope="col" style="width: 12%;">Harga</th>
                        <th scope="col" style="width: 12%;">Stok</th>
                        <th scope="col" style="width: 15%;">Gambar</th> 
                        <th scope="col" style="width: 23%;">Aksi</th> 
                    </tr>
                </thead>
                <tbody>
                    <?php 
                    if (!empty($menu_puding)): 
                        foreach ($menu_puding as $data):
                    ?>
                    
                    <tr>
                        <td>
                            <span class="fw-bold d-block"><?= htmlspecialchars($data['nama']); ?></span> 
                            <small class="text-muted">(Rasa: <?= htmlspecialchars($data['rasa']); ?>)</small>
                            <p class="mt-2 mb-0 small text-dark"><?= substr(htmlspecialchars($data['deskripsi']), 0, 80); ?>...</p>
                        </td>
                        <td class="fw-bold" style="color: var(--color-primary);"><?= format_rupiah($data['harga']); ?></td>
                        <td>
                            <?= get_stok_badge($data['stok']); ?>
                        </td>
                        
                        <td>
                            <img src="assets/img/<?= htmlspecialchars($data['gambar']); ?>" 
                                 alt="<?= htmlspecialchars($data['nama']); ?>" 
                                 width="100" >
                        </td>
                        
                        <td>
                            <a href="update.php?id=<?= $data['id']; ?>" class="btn btn-sm btn-edit-custom mb-1 w-100">
                                <i class="bi bi-pencil-square"></i> Edit
                            </a>
                            <a href="delete.php?id=<?= $data['id']; ?>" class="btn btn-sm btn-danger w-100" 
                            onclick="return confirm('Yakin ingin menghapus data <?= htmlspecialchars($data['nama']); ?>?')">
                                <i class="bi bi-trash"></i> Hapus
                            </a>
                        </td>
                    </tr>
                    
                    <?php 
                        endforeach; 
                    else: 
                    ?>
                    <tr>
                        <td colspan="5" class="text-center py-4">
                            <i class="bi bi-info-circle me-2"></i> Tidak ada data menu puding ditemukan.
                        </td>
                    </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
    
    
    <?php include 'includes/footer.php' ?>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>