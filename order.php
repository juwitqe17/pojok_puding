<?php
include 'koneksi.php'; 

$pesan_error = '';
$redirect_wa = '';
$nomor_admin = "6281234567890";
$data_menu_puding = []; 

$query_menu = "SELECT id, nama, harga, stok, gambar FROM puding WHERE stok > 0 ORDER BY nama ASC";
$result_menu = $koneksi->query($query_menu);

if ($result_menu && $result_menu->num_rows > 0) {
    while ($row = $result_menu->fetch_assoc()) {
        $data_menu_puding[] = $row;
    }
} else {
    $pesan_error = "Maaf, saat ini tidak ada menu puding yang tersedia untuk dipesan.";
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    
    if (empty($data_menu_puding)) {
        $pesan_error = "Proses pemesanan dibatalkan karena data menu tidak ditemukan.";
    } else {
        $nama        = $koneksi->real_escape_string(trim($_POST['nama'] ?? ''));
        $whatsapp    = $koneksi->real_escape_string(trim($_POST['whatsapp'] ?? ''));
        $alamat      = $koneksi->real_escape_string(trim($_POST['alamat'] ?? ''));
        $metode      = $koneksi->real_escape_string($_POST['metode'] ?? 'Transfer Bank');
        $catatan     = $koneksi->real_escape_string(trim($_POST['catatan'] ?? ''));
        
        if (empty($nama) || empty($whatsapp) || empty($alamat)) {
            $pesan_error = "Nama, WhatsApp, dan Alamat wajib diisi.";
        }
        
        $detail_pesanan_db = ''; 
        $detail_pesanan_wa = ''; 
        $total_harga = 0;
        $ada_pesanan = false; 
        $items_ordered = [];

        $menu_info = [];
        foreach ($data_menu_puding as $menu) {
            $menu_info[$menu['id']] = [
                'nama' => $menu['nama'],
                'harga' => $menu['harga'],
                'stok' => $menu['stok'],
            ];
        }

        if (empty($pesan_error)) {
            foreach ($_POST as $key => $value) {
                if (strpos($key, 'qty_') === 0) {
                    $id_produk = (int)substr($key, 4); 
                    $jumlah = (int)$value;

                    if ($jumlah > 0 && isset($menu_info[$id_produk])) {
                        $menu = $menu_info[$id_produk];

                        if ($jumlah > $menu['stok']) {
                            $pesan_error .= "Stok **{$menu['nama']}** tidak mencukupi. Maksimal yang bisa dipesan adalah {$menu['stok']} pcs. ";
                            continue;
                        }

                        $items_ordered[] = [
                            'id_produk' => $id_produk,
                            'nama' => $menu['nama'],
                            'jumlah' => $jumlah,
                            'harga_satuan' => $menu['harga'],
                        ];
                        $total_harga += ($jumlah * $menu['harga']);
                        $ada_pesanan = true;

                        $detail_pesanan_wa .= "- " . $menu['nama'] . ": " . $jumlah . " pcs%0A";
                    }
                }
            }
        }
        
        if (empty($pesan_error) && !$ada_pesanan) {
            $pesan_error = "Harap pilih minimal satu menu puding!";
        } 
        
        if (empty($pesan_error) && $ada_pesanan) {
            $detail_pesanan_db = json_encode($items_ordered);
            
            $update_stok_queries = [];
            foreach ($items_ordered as $item) {
                $update_stok_queries[] = "UPDATE puding SET stok = stok - {$item['jumlah']} WHERE id = {$item['id_produk']}";
            }

            $koneksi->begin_transaction();
            $success = true;

            $stmt = $koneksi->prepare("INSERT INTO pesanan (nama_pemesan, whatsapp, alamat, metode_pembayaran, catatan, detail_pesanan, total_harga) VALUES (?, ?, ?, ?, ?, ?, ?)");
            $stmt->bind_param("ssssssi", $nama, $whatsapp, $alamat, $metode, $catatan, $detail_pesanan_db, $total_harga);

            if (!$stmt->execute()) {
                $success = false;
                $pesan_error = "Maaf, gagal menyimpan pesanan ke database: " . $stmt->error;
            }
            $stmt->close();

            if ($success) {
                foreach ($update_stok_queries as $query) {
                    if (!$koneksi->query($query)) {
                        $success = false;
                        $pesan_error = "Maaf, gagal mengupdate stok: " . $koneksi->error;
                        break;
                    }
                }
            }

            if ($success) {
                $koneksi->commit();
                
                $textWA = urlencode(
                    "*Halo Admin Pojok Puding, saya mau pesan dong!*%0A%0A" .
                    "*Data Pemesan:*%0A" .
                    "Nama: {$nama}%0A" .
                    "Alamat: {$alamat}%0A" .
                    "WhatsApp: {$whatsapp}%0A" .
                    "Pembayaran: {$metode}%0A%0A" .
                    "*Detail Pesanan: (%2ATotal estimasi Rp " . number_format($total_harga, 0, ',', '.') . "%2A)*%0A" .
                    $detail_pesanan_wa . "%0A" .
                    "Catatan: {$catatan}%0A%0A" .
                    "Mohon info total harga fix (termasuk ongkir) ya, terima kasih!"
                );
                
                $redirect_wa = "https://wa.me/{$nomor_admin}?text={$textWA}";
                
            } else {
                $koneksi->rollback();
            }
        }
    }
}
$koneksi->close(); 
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pesan Puding - Pojok Puding</title>
    
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=EB+Garamond:ital,wght@0,400..800;1,400..800&family=Fraunces:ital,opsz,wght@0,9..144,100..900;1,9..144,100..900&family=Red+Hat+Mono:ital,wght@0,300..700;1,300..700&display=swap" rel="stylesheet">
    
    <style>
        /* CSS KHUSUS HALAMAN ORDER */
        body { 
            background-color: #f9fdf9; 
            font-family: 'EB Garamond', serif;
            color: #444;
        }
        .form-header { 
            font-family: 'Fraunces', serif; 
            color: #3b4d3b; 
            border-bottom: 3px solid #e0e0e0;
            padding-bottom: 10px;
            margin-bottom: 25px;
        }
        .puding-card { 
            transition: transform 0.2s, box-shadow 0.2s;
            border-radius: 12px;
            overflow: hidden;
            background-color: #fff;
        }
        .puding-card:hover { 
            transform: translateY(-5px); 
            box-shadow: 0 10px 20px rgba(0, 0, 0, 0.1);
        }
        .puding-card img {
            object-fit: cover;
            border-radius: 8px;
        }
        .menu-qty {
            width: 60px;
            border-radius: 8px;
            border: 1px solid #ccc;
            font-weight: bold;
            color: #3b4d3b;
        }
        .form-control, .form-select {
            border-radius: 8px;
            padding: 10px 15px;
            border: 1px solid #ddd;
        }
        .form-control:focus, .form-select:focus {
            border-color: #5d8a5d; 
            box-shadow: 0 0 0 0.25rem rgba(93, 138, 93, 0.25);
        }
        .btn-success {
            background-color: #3b4d3b !important;
            border-color: #3b4d3b !important;
            font-weight: bold;
            letter-spacing: 0.5px;
        }
        .btn-success:hover {
            background-color: #4a644a !important;
            border-color: #4a644a !important;
        }
    </style>
    
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
    
    <script src="https://cdn.tailwindcss.com"></script>
    <script> tailwind.config = { corePlugins: { preflight: false, } } </script>

</head>

<body>

    <?php include 'includes/navbar.php'; ?>

    <section class="bg-[#3b4d3b] text-white py-12 mb-5">
        <div class="container text-center">
            <br><br><br>
            <h1 class="display-4 fw-bold" style="font-family: 'Fraunces';">Formulir Pemesanan</h1>
            <p class="lead">Menu diambil dari database. Pesanan akan dicatat dan terhubung ke WhatsApp kami.</p>
        </div>
    </section>

    <div class="container pb-5">
        <?php if ($pesan_error): ?>
            <div class="alert alert-danger mb-4" role="alert">
                <i class="bi bi-exclamation-triangle-fill me-2"></i> <?= $pesan_error; ?>
            </div>
        <?php endif; ?>
        
        <div class="row justify-content-center">
            
            <div class="col-lg-5 mb-4">
                <h3 class="form-header mb-4">1. Pilih Menu (Stok Tersedia)</h3>
                
                <?php if (!empty($data_menu_puding)): ?>
                    <form id="orderForm" method="POST" action="order.php">
                    <?php foreach ($data_menu_puding as $puding): ?>
                        <div class="card mb-3 border-0 shadow-sm puding-card">
                            <div class="row g-0 align-items-center p-3">
                                <div class="col-3">
                                    <img src="assets/img/<?= htmlspecialchars($puding['gambar']); ?>" class="img-fluid rounded" alt="<?= htmlspecialchars($puding['nama']); ?>">
                                </div>
                                <div class="col-6 ps-3">
                                    <h6 class="mb-0 fw-bold"><?= htmlspecialchars($puding['nama']); ?></h6>
                                    <small class="text-muted">Rp <?= number_format($puding['harga'], 0, ',', '.'); ?> (Stok: <?= $puding['stok']; ?>)</small>
                                </div>
                                <div class="col-3 d-flex justify-content-end">
                                    <input 
                                        type="number" 
                                        name="qty_<?= $puding['id']; ?>" 
                                        class="form-control form-control-sm text-center menu-qty" 
                                        min="0"
                                        max="<?= $puding['stok']; ?>"
                                        value="0" 
                                        data-name="<?= htmlspecialchars($puding['nama']); ?>"
                                    >
                                </div>
                            </div>
                        </div>
                    <?php endforeach; ?>
                    
                <?php else: ?>
                    <div class="alert alert-info">
                        Saat ini tidak ada menu puding yang dapat dipesan.
                    </div>
                <?php endif; ?>
                </div>

            <div class="col-lg-6 offset-lg-1">
                <div class="bg-white p-5 rounded-xl shadow-lg border-t-4 border-[#3b4d3b]">
                    <h3 class="form-header mb-4">2. Data Pemesan</h3>
                    
                    <?php if (!empty($data_menu_puding)): ?>
                        <div class="mb-3">
                            <label for="nama" class="form-label fw-semibold">Nama Lengkap</label>
                            <input type="text" class="form-control" id="nama" name="nama" placeholder="Contoh: Budi Santoso" required>
                        </div>

                        <div class="mb-3">
                            <label for="whatsapp" class="form-label fw-semibold">Nomor WhatsApp</label>
                            <input type="tel" class="form-control" id="whatsapp" name="whatsapp" placeholder="0812xxxxxxx" required>
                        </div>

                        <div class="mb-3">
                            <label for="alamat" class="form-label fw-semibold">Alamat Pengiriman</label>
                            <textarea class="form-control" id="alamat" name="alamat" rows="3" placeholder="Jalan, Nomor Rumah, Patokan..." required></textarea>
                        </div>

                        <div class="mb-3">
                            <label for="metode" class="form-label fw-semibold">Metode Pembayaran</label>
                            <select class="form-select" id="metode" name="metode">
                                <option value="Transfer Bank">Transfer Bank (BCA/Mandiri)</option>
                                <option value="COD (Bayar di Tempat)">COD (Bayar di Tempat)</option>
                                <option value="E-Wallet (GoPay/OVO)">E-Wallet (GoPay/OVO)</option>
                            </select>
                        </div>
                        
                        <div class="mb-4">
                            <label for="catatan" class="form-label fw-semibold">Catatan Tambahan (Opsional)</label>
                            <textarea class="form-control" id="catatan" name="catatan" rows="2" placeholder="Misal: Jangan terlalu manis, extra vla, dll."></textarea>
                        </div>

                        <div class="d-grid gap-2">
                            <button type="submit" class="btn btn-success btn-lg shadow hover:scale-105 transition-transform">
                                <i class="bi bi-whatsapp me-2"></i> Kirim Pesanan via WhatsApp
                            </button>
                        </div>
                        <p class="text-center text-muted mt-3 small">Pesanan dicatat di sistem, admin akan membalas total harga & ongkir.</p>
                        
                    </form> <?php else: ?>
                        <div class="alert alert-info">
                            Tidak dapat menampilkan form data pemesan karena menu tidak tersedia.
                        </div>
                    <?php endif; ?>
                </div>
            </div>

        </div>
    </div>

    <?php include 'includes/footer.php'; ?>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
    
    <?php if ($redirect_wa): ?>
        <script>
            // Buka link WhatsApp setelah data berhasil disimpan ke DB
            window.open("<?= $redirect_wa; ?>", '_blank');
            
            // Opsional: Beri tahu pengguna bahwa data sudah tersimpan
            alert("Pesanan Anda telah berhasil dicatat! Anda akan diarahkan ke WhatsApp untuk konfirmasi pembayaran.");

            // Membersihkan form (agar pengguna tidak submit ganda)
            document.getElementById('orderForm').reset();
        </script>
    <?php endif; ?>

</body>
</html>