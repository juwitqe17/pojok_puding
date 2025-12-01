<?php
include 'koneksi.php'; 

if (!isset($koneksi) || $koneksi->connect_error) {
    die("Koneksi gagal: Cek file koneksi.php Anda.");
}

$pesan_error = '';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    
    $nama      = trim($_POST['nama']);
    $rasa      = trim($_POST['rasa']);
    $harga     = (int)$_POST['harga'];
    $stok      = (int)$_POST['stok'];
    $deskripsi = trim($_POST['deskripsi']);
    $gambar    = '';
    
    if (empty($nama) || empty($rasa) || empty($deskripsi) || $harga <= 0) {
        $pesan_error = "Semua kolom wajib diisi, dan Harga/Stok harus lebih dari nol.";
    } else {
        
        if (isset($_FILES['gambar']) && $_FILES['gambar']['error'] == 0) {
            
            $target_dir = __DIR__ . "/assets/img/";
            
            $file_name = basename($_FILES["gambar"]["name"]);
            $file_extension = strtolower(pathinfo($file_name, PATHINFO_EXTENSION));
            $new_file_name = uniqid('puding_') . "." . $file_extension; 
            $target_file = $target_dir . $new_file_name;
            $upload_ok = 1;
            
            if($file_extension != "jpg" && $file_extension != "png" && $file_extension != "jpeg") {
                $pesan_error = "Maaf, hanya file JPG, JPEG, & PNG yang diizinkan.";
                $upload_ok = 0;
            }

            if ($upload_ok == 1) {
                if (move_uploaded_file($_FILES["gambar"]["tmp_name"], $target_file)) {
                    $gambar = $new_file_name;
                } else {
                    $pesan_error = "Maaf, terjadi kesalahan saat mengunggah file. Pastikan folder 'assets/img/' memiliki izin tulis (write permission).";
                }
            }
        } else {
            $gambar = 'default.jpg'; 
        }

        if (empty($pesan_error)) {
            $stmt = $koneksi->prepare("INSERT INTO puding (nama, rasa, harga, stok, deskripsi, gambar) VALUES (?, ?, ?, ?, ?, ?)");
            $stmt->bind_param("ssiiss", $nama, $rasa, $harga, $stok, $deskripsi, $gambar);

            if ($stmt->execute()) {
                
                $stmt->close();
                $koneksi->close();
                header("Location: data.php?status=success_add");
                exit();
                
            } else {
                $pesan_error = "Gagal menambahkan data: " . $stmt->error;
            }
            $stmt->close();
        }
    }
}

?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tambah Puding Baru | Pojok Puding</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    
    <!-- Custom Fonts (Inter for a modern look) -->
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@100..900&display=swap" rel="stylesheet">

    <style>
        /* ================================================= */
        /* === SKEMA WARNA KUSTOM (DISINKRONKAN) === */
        /* ================================================= */
        :root {
            --color-primary: #3b4d3b;      /* Hijau Tua */
            --color-accent: #FCB53B;      /* Kuning Cerah */
            --color-contrast: #A72703;     /* Cokelat Merah */
            --color-light: #f9fdf9;        /* Hampir Putih */
            --color-background: #e9ecef;   /* Latar Belakang Admin */
            --font-family: 'Inter', system-ui, -apple-system, "Segoe UI", Roboto, "Helvetica Neue", "Noto Sans", "Liberation Sans", Arial, sans-serif;
        }

        body {
            background-color: var(--color-background);
            font-family: var(--font-family); 
        }

        /* Styling Judul Halaman (Sama dengan data.php) */
        h2 {
            color: var(--color-primary);
            font-weight: 800; 
            padding-bottom: 10px;
            border-bottom: 4px solid var(--color-accent); 
            display: inline-block;
            margin-bottom: 0 !important;
        }
        
        /* Tombol Aksi (Tombol Simpan menggunakan Primary Color) */
        .btn-simpan-custom {
            background-color: var(--color-primary); 
            color: var(--color-light); 
            border-color: var(--color-primary);
            font-weight: 700;
            padding: 10px 20px;
            border-radius: 8px;
            transition: all 0.3s;
        }
        .btn-simpan-custom:hover {
            background-color: #2a578a; /* Warna sedikit lebih gelap */
            border-color: #2a578a;
            transform: translateY(-1px);
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.15);
        }

        /* Tombol Kembali (Sama dengan data.php) */
        .btn-outline-custom {
            color: #6c757d; 
            border-color: #6c757d;
            transition: all 0.3s;
        }
        .btn-outline-custom:hover {
            background-color: #6c757d;
            color: #536457ff !important;
        }

        /* Card Form */
        .card-form {
            border-radius: 12px;
            box-shadow: 0 8px 25px rgba(0, 0, 0, 0.1); 
            border: none;
        }

        /* Responsive adjustments */
        @media (max-width: 767.98px) {
            h2 {
                text-align: center;
                border-bottom: none;
            }
            .d-flex.justify-content-between.align-items-center {
                flex-direction: column;
                align-items: center !important;
            }
        }
    </style>
</head>

<body class="admin-page">
    <div style="padding-top: 60px;">
        <?php include 'includes/navbar.php' ?>
    </div>
        <br>
    <div class="container my-5">
        
        <!-- JUDUL DAN TOMBOL KEMBALI (Layout disamakan dengan data.php dan update.php) -->
        <div class="d-flex flex-column flex-md-row justify-content-between align-items-center mt-4 mb-5">
            <!-- Tombol Kembali -->
            <a href="data.php" class="btn btn-outline-custom mb-3 mb-md-0 order-md-1">
                <i class="bi bi-arrow-left-circle-fill me-1"></i> Kembali ke Data Menu
            </a>
            
            <!-- Judul Halaman (Dirapikan) -->
            <h2 class="text-center order-md-2">Tambah Menu Puding Baru 🍰</h2>
            
            <!-- Div kosong untuk menjaga keseimbangan layout desktop -->
            <div style="width: 200px;" class="order-md-3"></div>
        </div>
        
        <!-- Pesan Error/Sukses -->
        <?php if ($pesan_error): ?>
            <div class="alert alert-danger" role="alert">
                <i class="bi bi-exclamation-triangle-fill me-2"></i><?= $pesan_error; ?>
            </div>
        <?php endif; ?>

        <!-- FORMULIR INPUT -->
        <div class="card card-form p-4">
            <div class="card-body">
                <form method="POST" action="create.php" enctype="multipart/form-data">
                    
                    <div class="row g-4">
                        <div class="col-md-6">
                            <label for="nama" class="form-label fw-bold">Nama Puding</label>
                            <input type="text" class="form-control form-control-lg" id="nama" name="nama" required 
                                value="<?= isset($nama) ? htmlspecialchars($nama) : '' ?>">
                        </div>
                        <div class="col-md-6">
                            <label for="rasa" class="form-label fw-bold">Rasa Puding</label>
                            <input type="text" class="form-control form-control-lg" id="rasa" name="rasa" required
                                value="<?= isset($rasa) ? htmlspecialchars($rasa) : '' ?>">
                        </div>
                        
                        <div class="col-md-4">
                            <label for="harga" class="form-label fw-bold">Harga (Rp)</label>
                            <input type="number" class="form-control form-control-lg" id="harga" name="harga" required min="1000"
                                value="<?= isset($harga) ? htmlspecialchars($harga) : '' ?>">
                        </div>
                        <div class="col-md-4">
                            <label for="stok" class="form-label fw-bold">Stok Awal (Jumlah)</label>
                            <input type="number" class="form-control form-control-lg" id="stok" name="stok" required min="0"
                                value="<?= isset($stok) ? htmlspecialchars($stok) : '' ?>">
                        </div>
                        <div class="col-md-4">
                            <label for="gambar" class="form-label fw-bold">Gambar Puding</label>
                            <input type="file" class="form-control" id="gambar" name="gambar" accept="image/jpeg,image/png">
                            <small class="text-muted d-block mt-1">Maks. ukuran 5MB. Biarkan kosong untuk gambar default.</small>
                        </div>

                        <div class="col-12">
                            <label for="deskripsi" class="form-label fw-bold">Deskripsi Puding</label>
                            <textarea class="form-control" id="deskripsi" name="deskripsi" rows="4" required>
                                <?= isset($deskripsi) ? htmlspecialchars($deskripsi) : '' ?>
                            </textarea>
                        </div>
                    </div>
                    
                    <button type="submit" class="btn btn-simpan-custom mt-5 w-100">
                        <i class="bi bi-plus-circle-fill me-1"></i> SIMPAN DATA PUDING
                    </button>
                </form>
            </div>
        </div>
    </div>
    
    <?php include 'includes/footer.php' ?>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>