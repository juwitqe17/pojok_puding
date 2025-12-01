<?php
// Pastikan file koneksi sudah disertakan
include 'koneksi.php'; 

// Cek apakah koneksi berhasil dibuat
if (!isset($koneksi) || $koneksi->connect_error) {
    die("Koneksi gagal: Cek file koneksi.php Anda.");
}

// 1. Validasi ID Pesanan
if (!isset($_GET['id']) || !is_numeric($_GET['id']) || $_GET['id'] <= 0) {
    // Redirect ke halaman daftar jika ID tidak valid
    header('Location: pembeli_data.php'); 
    exit;
}

$id_pesanan = (int)$_GET['id'];

// 2. Ambil data pesanan berdasarkan ID (Menggunakan Prepared Statements)
$sql = "SELECT id, nama_pemesan, whatsapp, alamat, metode_pembayaran, catatan, detail_pesanan, total_harga, status_pesanan, tanggal_pesan 
        FROM pesanan 
        WHERE id = ?";
$stmt = $koneksi->prepare($sql);

if (!$stmt) {
    die("Error menyiapkan query: " . $koneksi->error);
}

$stmt->bind_param("i", $id_pesanan);
$stmt->execute();
$result = $stmt->get_result();
$pesanan = $result->fetch_assoc();
$stmt->close();

// Periksa jika pesanan tidak ditemukan
if (!$pesanan) {
    echo "<!DOCTYPE html><html lang='id'><head><title>404 Not Found</title></head><body>
          <div style='text-align: center; margin-top: 50px;'>
          <h2>Pesanan Tidak Ditemukan</h2>
          <p>Pesanan dengan ID #{$id_pesanan} tidak ditemukan dalam database.</p>
          <a href='pembeli_data.php'>Kembali ke Daftar Pesanan</a>
          </div></body></html>";
    exit;
}

// 3. Dekode detail_pesanan (Asumsi ini adalah string JSON)
$detail_item = [];
$json_decode_error = false;
if (!empty($pesanan['detail_pesanan'])) {
    $detail_item = json_decode($pesanan['detail_pesanan'], true);
    
    // Pengecekan jika decode gagal atau hasilnya bukan array
    if (json_last_error() !== JSON_ERROR_NONE || !is_array($detail_item)) {
        $detail_item = []; // Reset jika gagal
        $json_decode_error = true;
        error_log("Gagal mendekode detail_pesanan untuk ID #{$id_pesanan}: " . $pesanan['detail_pesanan']);
    }
} else {
    $json_decode_error = true; // Kasus JSON kosong
}

$koneksi->close(); 

// Fungsi bantuan untuk menampilkan badge status
function get_status_badge($status) {
    $status_lower = strtolower($status);
    $badge_class = '';
    // Menggunakan warna kustom
    if ($status_lower == 'baru') {
        // Status Baru menggunakan Kuning Pucat (color-secondary)
        $badge_class = 'bg-secondary text-dark status-baru'; 
    } elseif ($status_lower == 'diproses') {
        // Status Diproses menggunakan Kuning Cerah (color-accent)
        $badge_class = 'bg-warning text-dark status-diproses';
    } elseif ($status_lower == 'selesai') {
        // Status Selesai menggunakan Hijau Tua (color-primary)
        $badge_class = 'bg-success status-selesai';
    } else { 
        // Status Batal menggunakan Cokelat Merah (color-contrast)
        $badge_class = 'bg-danger status-batal';
    }
    return "<span class='badge {$badge_class} fw-bold'>" . htmlspecialchars(ucwords($status)) . "</span>";
}

// Fungsi format Rupiah
function format_rupiah($angka) {
    return 'Rp ' . number_format($angka, 0, ',', '.');
}

// Daftar status yang tersedia untuk diubah
$available_status = ['Baru', 'Diproses', 'Selesai', 'Batal'];
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pojok Puding | Detail Pesanan #<?= $pesanan['id']; ?></title>

    <!-- Bootstrap 5 -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Bootstrap Icons -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    
    <!-- Custom Styles -->
    <style>
        /* Variabel Warna Kustom BARU */
        :root {
            --color-primary: #3b4d3b;      /* Hijau Tua */
            --color-accent: #FCB53B;      /* Kuning Cerah */
            --color-secondary: #FFE797;    /* Kuning Pucat (digunakan untuk background) */
            --color-contrast: #A72703;     /* Cokelat Merah */
            --color-light: #f9fdf9;        /* Hampir Putih */
            --color-background: #e9ecef;   /* Latar Belakang Default Bootstrap */
            --color-card: var(--color-light); 
            /* Mengganti font Inter dengan font sistem standar (Bootstrap default) */
            --font-family: system-ui, -apple-system, "Segoe UI", Roboto, "Helvetica Neue", "Noto Sans", "Liberation Sans", Arial, sans-serif, "Apple Color Emoji", "Segoe UI Emoji", "Segoe UI Symbol", "Noto Color Emoji";
        }

        body {
            background-color: var(--color-background);
            font-family: var(--font-family);
        }
        .container { 
            padding-top: 40px; 
            padding-bottom: 60px; 
            max-width: 1200px;
        }

        /* Judul Halaman */
        h2 {
            color: var(--color-primary);
            font-weight: 800;
        }
        .title-wrapper {
            border-bottom: 4px solid var(--color-accent); /* Menggunakan aksen sebagai pemisah */
            padding-bottom: 10px;
            margin-bottom: 20px;
        }

        /* Kartu Detail */
        .card-detail {
            border-radius: 12px;
            box-shadow: 0 8px 25px rgba(0, 0, 0, 0.1); /* Shadow lebih tebal */
            border: none;
            background-color: var(--color-card);
        }

        /* Header Card */
        .card-detail .card-header {
            background-color: var(--color-primary); /* Header warna primer (Hijau Tua) */
            color: white;
            border-top-left-radius: 12px;
            border-top-right-radius: 12px;
            font-weight: 700;
            padding: 1rem 1.25rem;
            border-bottom: none;
        }

        /* DL List Styling */
        .card-body dl dt {
            font-weight: 600;
            color: #495057; /* Warna teks lebih gelap */
        }
        .card-body dl dd {
            font-weight: 500;
        }
        /* Icon Colors adjusted to new scheme */
        .card-detail-info .bi-person-circle { color: #198754 !important; }
        .card-detail-alamat .bi-geo-alt-fill { color: var(--color-accent) !important; }
        .card-detail-items .bi-basket-fill { color: var(--color-contrast) !important; }

        /* Tombol Status */
        .btn-update-status {
            background-color: var(--color-contrast); /* Cokelat Merah untuk tombol aksi */
            border-color: var(--color-contrast);
            color: white;
            transition: all 0.3s;
            font-weight: 600;
            border-radius: 8px;
        }
        .btn-update-status:hover {
            background-color: #882200; /* Warna kontras yang lebih gelap saat hover */
            border-color: #882200;
            transform: translateY(-1px);
        }
        
        /* Table Rincian Item */
        .table {
            border-collapse: separate;
            border-spacing: 0;
        }
        .table th, .table td {
            padding: 1rem;
        }
        .table-hover tbody tr:hover {
            background-color: #f1f1f1;
        }
        
        /* Total Section Styling */
        .table tfoot tr {
            font-size: 1.1rem;
        }
        .table-success, .table-success td {
            /* Total Harga Resmi - Sesuai Primary Color (Hijau Tua) */
            background-color: #d1e7dd !important; 
            color: var(--color-primary) !important;
        }
        .table-secondary, .table-secondary td {
            background-color: #f8f9fa !important; 
            color: #495057 !important;
        }
        .table-danger, .table-danger td {
            /* Selisih - Sesuai Contrast Color (Cokelat Merah) */
            background-color: #f8d7da !important;
            color: var(--color-contrast) !important;
        }
        
        /* Badge Status Customization */
        .badge.bg-success { background-color: var(--color-primary) !important; } /* Selesai -> Hijau Tua */
        .badge.bg-warning { background-color: var(--color-accent) !important; } /* Diproses -> Kuning Cerah */
        .badge.bg-info { background-color: var(--color-secondary) !important; } /* Baru -> Kuning Pucat */
        .badge.bg-danger { background-color: var(--color-contrast) !important; } /* Batal -> Cokelat Merah */


        /* Responsive adjustments */
        @media (max-width: 991.98px) {
            .container { padding: 20px 15px; }
            .d-flex.justify-content-between.align-items-center.mb-4 {
                flex-direction: column;
                align-items: flex-start !important;
            }
            .d-flex.justify-content-between.align-items-center.mb-4 > .title-wrapper {
                order: -1;
                width: 100%;
                text-align: center;
                margin-bottom: 20px !important;
                border-bottom: none;
            }
            .d-flex.justify-content-between.align-items-center.mb-4 > div:last-child {
                display: none; 
            }
        }
    </style>
</head>

<body>
    <div style="padding-top: 60px;">
        <?php include 'includes/navbar.php' ?>
    </div>
        <br>
    <div class="container">
        <!-- Header -->
        <div class="d-flex justify-content-between align-items-center mb-4">
            <a href="data_pemesan.php" class="btn btn-outline-secondary btn-sm">
                <i class="bi bi-arrow-left-circle me-1"></i> Kembali ke Daftar Pesanan
            </a>
            <div class="title-wrapper">
                <h2>DETAIL PESANAN #<?= $pesanan['id']; ?></h2>
            </div>
            <!-- Div kosong untuk menjaga keseimbangan layout desktop -->
            <div style="width: 210px;">&nbsp;</div>
        </div>

        <div class="row g-4">
            <!-- Kolom Kiri: Informasi Pembeli & Aksi -->
            <div class="col-lg-5">
                
                <!-- Card 1: Informasi Pemesan & Status -->
                <div class="card card-detail mb-4">
                    <div class="card-header">
                        <i class="bi bi-person-circle me-2"></i> INFORMASI PEMESAN
                    </div>
                    <div class="card-body">
                        <dl class="row mb-0">
                            <dt class="col-sm-5">Status Pesanan</dt>
                            <dd class="col-sm-7"><?= get_status_badge($pesanan['status_pesanan']); ?></dd>

                            <dt class="col-sm-5">Nama Pemesan</dt>
                            <dd class="col-sm-7 fw-bold"><?= htmlspecialchars($pesanan['nama_pemesan']); ?></dd>
                            
                            <dt class="col-sm-5">Nomor WhatsApp</dt>
                            <dd class="col-sm-7">
                                <a href="https://wa.me/<?= preg_replace('/[^0-9+]/', '', $pesanan['whatsapp']); ?>" target="_blank" class="text-decoration-none">
                                    <i class="bi bi-whatsapp me-1 text-success"></i> <?= htmlspecialchars($pesanan['whatsapp']); ?>
                                </a>
                            </dd>

                            <dt class="col-sm-5">Tanggal Pesan</dt>
                            <dd class="col-sm-7"><?= date('d F Y', strtotime($pesanan['tanggal_pesan'])); ?> Pukul <?= date('H:i', strtotime($pesanan['tanggal_pesan'])); ?> WIB</dd>

                        </dl>
                    </div>
                </div>

                <!-- Card 2: Pengiriman, Pembayaran & Catatan -->
                <div class="card card-detail mb-4">
                    <div class="card-header" style="background-color: var(--color-accent);">
                        <i class="bi bi-truck me-2"></i> PENGIRIMAN & PEMBAYARAN
                    </div>
                    <div class="card-body">
                        <dl class="row mb-0">
                            <dt class="col-sm-5">Metode Bayar</dt>
                            <dd class="col-sm-7 fw-bold" style="color: var(--color-contrast);"><?= htmlspecialchars($pesanan['metode_pembayaran']); ?></dd>
                            
                            <dt class="col-sm-5">Alamat Kirim</dt>
                            <dd class="col-sm-7">
                                <p class="mb-0 small text-wrap"><?= nl2br(htmlspecialchars($pesanan['alamat'])); ?></p>
                            </dd>

                            <dt class="col-sm-5 pt-3">Catatan Khusus</dt>
                            <dd class="col-sm-7 pt-3">
                                <p class="mb-0 small" style="color: var(--color-contrast); font-style: italic;">
                                    <?= !empty($pesanan['catatan']) ? nl2br(htmlspecialchars($pesanan['catatan'])) : '- Tidak Ada Catatan Khusus -'; ?>
                                </p>
                            </dd>
                        </dl>
                    </div>
                </div>

                <!-- Card 3: Aksi Status -->
                <?php if (strtolower($pesanan['status_pesanan']) != 'selesai' && strtolower($pesanan['status_pesanan']) != 'batal'): ?>
                <div class="card card-detail">
                    <div class="card-header" style="background-color: var(--color-accent); color: #333;">
                        <i class="bi bi-arrow-repeat me-2"></i> AKSI: PERBARUI STATUS
                    </div>
                    <div class="card-body">
                        <!-- Aksi form menunjuk ke file update_status.php -->
                        <form action="update_status.php" method="POST">
                            <input type="hidden" name="id_pesanan" value="<?= $pesanan['id']; ?>">
                            <div class="mb-3">
                                <label for="new_status" class="form-label fw-bold">Ubah Status Menjadi:</label>
                                <select class="form-select form-select-lg" id="new_status" name="new_status" required>
                                    <option value="" disabled selected>Pilih Status Baru</option>
                                    <?php foreach ($available_status as $status_option): 
                                        if (strtolower($status_option) != strtolower($pesanan['status_pesanan'])):
                                    ?>
                                        <option value="<?= htmlspecialchars($status_option); ?>"><?= ucwords($status_option); ?></option>
                                    <?php 
                                        endif;
                                    endforeach; 
                                    ?>
                                </select>
                            </div>
                            <button type="submit" class="btn btn-update-status btn-lg w-100">
                                <i class="bi bi-check-circle me-1"></i> SIMPAN PERUBAHAN STATUS
                            </button>
                        </form>
                    </div>
                </div>
                <?php endif; ?>

            </div>

            <!-- Kolom Kanan: Rincian Item Pesanan -->
            <div class="col-lg-7">
                <div class="card card-detail h-100">
                    <div class="card-header">
                        <i class="bi bi-basket-fill me-2"></i> RINCIAN ITEM PESANAN
                    </div>
                    <div class="card-body p-0">
                        <div class="table-responsive">
                            <table class="table table-striped table-hover mb-0">
                                <thead class="table-light">
                                    <tr>
                                        <th style="width: 5%;">#</th>
                                        <th style="width: 45%;">Menu Puding</th>
                                        <th style="width: 15%;" class="text-center">Qty</th>
                                        <th style="width: 35%;" class="text-end">Subtotal</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php 
                                    $item_number = 1;
                                    $total_item_dihitung = 0;
                                    
                                    if ($json_decode_error):
                                    ?>
                                        <tr>
                                            <td colspan="4" class="text-center text-danger py-3">
                                                <i class="bi bi-exclamation-octagon-fill me-1"></i> Error: Data item pesanan tidak valid atau kosong.
                                            </td>
                                        </tr>
                                    <?php 
                                    elseif (!empty($detail_item)): 
                                        foreach ($detail_item as $item):
                                            $qty = $item['qty'] ?? $item['jumlah'] ?? $item['quantity'] ?? 0;
                                            $harga_satuan = $item['harga_satuan'] ?? $item['harga'] ?? 0;
                                            $nama_item = $item['nama'] ?? 'NAMA ITEM HILANG';
                                            
                                            $subtotal = $qty * $harga_satuan;
                                            $total_item_dihitung += $subtotal;
                                    ?>
                                    <tr>
                                        <td><?= $item_number++; ?></td>
                                        <td>
                                            <span class="fw-bold d-block"><?= htmlspecialchars($nama_item); ?></span>
                                            <small class="text-muted"><?= format_rupiah($harga_satuan); ?></small>
                                        </td>
                                        <td class="text-center fw-bold"><?= $qty; ?></td>
                                        <td class="text-end fw-bold" style="color: var(--color-primary);"><?= format_rupiah($subtotal); ?></td>
                                    </tr>
                                    <?php 
                                        endforeach; 
                                    else:
                                    ?>
                                        <tr>
                                            <td colspan="4" class="text-center text-secondary py-3">Tidak ada item yang terdaftar dalam pesanan ini.</td>
                                        </tr>
                                    <?php endif; ?>
                                </tbody>
                                <tfoot>
                                    <tr class="table-secondary">
                                        <td colspan="3" class="fw-bold text-end">TOTAL DIHITUNG (Dari Item)</td>
                                        <td class="fw-bold text-end"><?= format_rupiah($total_item_dihitung); ?></td>
                                    </tr>
                                    <tr class="table-success">
                                        <td colspan="3" class="fw-bold text-end">TOTAL HARGA RESMI (Dari Database)</td>
                                        <td class="fw-bold text-end fs-5" style="color: var(--color-primary) !important;"><?= format_rupiah($pesanan['total_harga']); ?></td>
                                    </tr>
                                    <?php 
                                    if ($total_item_dihitung != $pesanan['total_harga']):
                                        $selisih = $pesanan['total_harga'] - $total_item_dihitung;
                                    ?>
                                    <tr class="table-danger">
                                        <td colspan="4" class="text-center small py-2">
                                            <i class="bi bi-exclamation-triangle-fill me-1"></i> 
                                            Ada selisih **<?= format_rupiah(abs($selisih)); ?>**. Cek apakah ada biaya **Ongkir/Diskon** yang belum tercatat atau ada **Data Error**.
                                        </td>
                                    </tr>
                                    <?php endif; ?>
                                </tfoot>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <?php include 'includes/footer.php' ?>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>