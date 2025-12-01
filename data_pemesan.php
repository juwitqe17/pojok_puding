<?php
include 'koneksi.php'; 

if (!isset($koneksi) || $koneksi->connect_error) {
    die("Koneksi gagal: Cek file koneksi.php Anda.");
}

$sql = "SELECT id, nama_pemesan, whatsapp, alamat, metode_pembayaran, catatan, detail_pesanan, total_harga, status_pesanan, tanggal_pesan FROM pesanan ORDER BY tanggal_pesan DESC";
$result = $koneksi->query($sql);

$data_pemesanan = [];
if ($result && $result->num_rows > 0) {
    while($row = $result->fetch_assoc()) {
        $data_pemesanan[] = $row;
    }
}
$koneksi->close(); 

function get_status_badge($status) {
    $status_lower = strtolower($status);
    $badge_class = '';
    
    if ($status_lower == 'baru') {
        $badge_class = 'bg-secondary text-dark'; 
    } 
    elseif ($status_lower == 'diproses') {
        $badge_class = 'bg-warning text-dark';
    } 
    elseif ($status_lower == 'selesai') {
        $badge_class = 'bg-success';
    } 
    else { 
        $badge_class = 'bg-danger';
    }
    return "<span class='badge {$badge_class} fw-bold mb-2 d-block'>" . htmlspecialchars(ucwords($status)) . "</span>";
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
    <title>Pojok Puding | Data Pemesanan</title>

    <!-- Bootstrap 5 -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" 
              rel="stylesheet">
    
    <!-- Bootstrap Icons -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">

    <style>
        /* ================================================= */
        /* === SKEMA WARNA KUSTOM (DISINKRONKAN) === */
        /* ================================================= */
        :root {
            --color-primary: #3b4d3b;      /* Hijau Tua */
            --color-accent: #FCB53B;      /* Kuning Cerah */
            --color-secondary: #FFE797;    /* Kuning Pucat (untuk status Baru) */
            --color-contrast: #A72703;     /* Cokelat Merah (untuk tombol Aksi/Batal) */
            --color-light: #f9fdf9;        /* Hampir Putih */
            --color-background: #e9ecef;   /* Latar Belakang Admin */
            /* Menggunakan font sistem standar */
            --font-family: system-ui, -apple-system, "Segoe UI", Roboto, "Helvetica Neue", "Noto Sans", "Liberation Sans", Arial, sans-serif, "Apple Color Emoji", "Segoe UI Emoji", "Segoe UI Symbol", "Noto Color Emoji";
        }

        body {
            background-color: var(--color-background);
            font-family: var(--font-family); /* Font sistem standar */
        }

        /* Navigasi dan Footer */
        .navbar-puding-kustom, .footer-puding-kustom { 
            background-color: var(--color-primary) !important; 
        }
        .navbar-puding-kustom .navbar-brand { 
            color: var(--color-light) !important; 
        }
        .footer-puding-kustom { color: var(--color-light); }
        .footer-puding-kustom a { color: var(--color-light) !important; transition: color 0.3s; }
        .footer-puding-kustom a:hover { color: var(--color-accent) !important; }

        /* Judul Halaman */
        h2 {
            color: var(--color-primary);
            font-weight: 800; /* Dibuat lebih tebal */
            padding-bottom: 10px;
            border-bottom: 4px solid var(--color-accent); /* Border menggunakan warna aksen */
            display: inline-block;
            margin-bottom: 0 !important; 
        }

        /* Tombol Kembali ke Beranda (Disamakan dengan btn-outline-secondary di detail_pesanan.php) */
        .btn-outline-custom {
            color: #6c757d; 
            border-color: #6c757d;
            transition: all 0.3s;
        }
        .btn-outline-custom:hover {
            background-color: #6c757d;
            color: #718674ff !important;
        }
        .btn-outline-custom a {
            color: inherit !important;
            text-decoration: none;
        }

        /* Styling Tabel Utama */
        .table {
            background-color: #fff;
            border-radius: 12px;
            overflow: hidden;
            box-shadow: 0 5px 20px rgba(0, 0, 0, 0.1); /* Shadow lebih menonjol */
        }
        .thead-custom { 
            background-color: var(--color-primary) !important; 
            color: var(--color-light); 
        }
        .thead-custom th {
            border: none;
            padding: 15px 10px;
        }

        /* Styling Baris */
        .table-striped > tbody > tr:nth-of-type(odd) {
            background-color: #fcfdff; 
        }
        .table-hover tbody tr:hover {
            background-color: #f1f1f1 !important; /* Warna hover lebih netral */
        }
        .table td {
            vertical-align: middle;
            padding: 12px 10px;
        }

        /* Badge Status Customization (Mapping ke Bootstrap classes dengan warna kustom) */
        .badge.bg-secondary { background-color: var(--color-secondary) !important; } /* Baru -> Kuning Pucat */
        .badge.bg-warning { background-color: var(--color-accent) !important; } /* Diproses -> Kuning Cerah */
        .badge.bg-success { background-color: var(--color-primary) !important; } /* Selesai -> Hijau Tua */
        .badge.bg-danger { background-color: var(--color-contrast) !important; } /* Batal -> Cokelat Merah */
        
        .badge {
            font-size: 0.85em; /* Dibuat sedikit lebih kecil */
            padding: 0.4em 0.8em;
            border-radius: 50rem; 
            min-width: 80px; 
            text-align: center;
        }
        
        /* Tombol Aksi */
        .btn-detail-custom {
            background-color: var(--color-primary); 
            border-color: var(--color-primary);
            color: white; 
            font-weight: 600;
            transition: all 0.3s;
        }
        .btn-detail-custom:hover {
            background-color: #2a578a; /* Warna sedikit lebih gelap dari primary */
            border-color: #2a578a;
            color: white;
            box-shadow: 0 2px 5px rgba(59, 77, 59, 0.4); /* Shadow sesuai warna primary baru */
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
                margin-bottom: 10px;
            }
            .d-flex.justify-content-between.align-items-center.mb-4 > div:last-child {
                display: none; 
            }
        }
    </style>
</head>

<body class="admin-page">
    <div style="padding-top: 60px;">
        <?php include 'includes/navbar.php' ?>
    </div>
    
    <div class="container my-5 mb-5">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <!-- Elemen Kiri: Tombol Kembali (Diubah menjadi btn-outline-custom) -->
            <button type="button" class="btn btn-outline-custom">
                <a href="/pojok_puding/index.php#beranda">
                    <i class="bi bi-house-door-fill me-1"></i> Kembali ke Beranda
                </a>
            </button>
            
            <!-- Elemen Tengah: Judul Halaman -->
            <h2 class="text-center my-3">Data Pesanan & Pembeli</h2>

            <!-- Elemen Kanan: Kosong -->
            <div style="width: 200px;">&nbsp;</div>
        </div>
        
        <div class="table-responsive">
            <table class="table table-striped table-hover" id="tabel-pemesanan">
                <thead class="thead-custom">
                    <tr>
                        <th scope="col" style="width: 15%;">Tanggal Pesan</th>
                        <th scope="col" style="width: 25%;">Nama Pemesan & WA</th>
                        <th scope="col" style="width: 30%;">Alamat Kirim & Bayar</th>
                        <th scope="col" style="width: 15%;">Total Harga</th>
                        <th scope="col" style="width: 15%;">Status & Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php 
                    if (!empty($data_pemesanan)): 
                        foreach ($data_pemesanan as $data):
                            // Logika status kini dipindah ke fungsi get_status_badge()
                            $tanggal_pesan = date('d M Y, H:i', strtotime($data['tanggal_pesan']));
                    ?>
                    
                    <tr>
                        <td class="small text-muted"><?= htmlspecialchars($tanggal_pesan); ?></td>
                        <td>
                            <!-- Nama Pemesan -->
                            <span class="fw-bold d-block"><?= htmlspecialchars($data['nama_pemesan']); ?></span> 
                            <!-- Nomor WhatsApp -->
                            <small class="text-muted"><i class="bi bi-whatsapp me-1"></i> <?= htmlspecialchars($data['whatsapp']); ?></small>
                        </td>
                        <td>
                            <!-- Alamat -->
                            <span class="d-block text-truncate" title="<?= htmlspecialchars($data['alamat']); ?>"><?= htmlspecialchars($data['alamat']); ?></span>
                            <!-- Metode Pembayaran -->
                            <small class="text-info"><i class="bi bi-wallet2 me-1"></i> <?= htmlspecialchars($data['metode_pembayaran']); ?></small>
                        </td>
                        <td class="fw-bold" style="color: var(--color-primary);"><?= format_rupiah($data['total_harga']); ?></td>
                        
                        <td>
                            <!-- Status Pesanan (Menggunakan fungsi baru) -->
                            <?= get_status_badge($data['status_pesanan']); ?>
                            
                            <!-- Tombol Aksi Detail Pesanan - Menggunakan id (primary key) -->
                            <a href="detail_pesanan.php?id=<?= $data['id']; ?>" class="btn btn-sm btn-detail-custom w-100">
                                <i class="bi bi-eye"></i> Detail
                            </a>
                        </td>
                    </tr>
                    
                    <?php 
                        endforeach; 
                    else: 
                    ?>
                    <tr>
                        <td colspan="5" class="text-center py-4">
                            <i class="bi bi-info-circle me-2"></i> Belum ada data pesanan yang masuk.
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