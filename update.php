<?php
// 1. Sertakan file koneksi database
include 'koneksi.php';

// Cek apakah koneksi berhasil dibuat
if (!isset($koneksi) || $koneksi->connect_error) {
    die("Koneksi gagal: Cek file koneksi.php Anda.");
}

$pesan_error = '';
$data_puding = null; // Variabel untuk menampung data yang akan diedit

// Pastikan ID ada di URL sebelum memproses apapun
if (!isset($_GET['id']) || !is_numeric($_GET['id']) || $_GET['id'] <= 0) {
    // Redirect ke data.php jika ID tidak valid
    header("Location:data.php?status=error_no_id");
    exit();
}

$id_edit = (int)$_GET['id'];

// --- BAGIAN 1: Mengambil Data Lama untuk Ditampilkan di Form (READ) ---
// Gunakan prepared statement untuk mengambil data
$stmt_select = $koneksi->prepare("SELECT * FROM puding WHERE id = ?");
$stmt_select->bind_param("i", $id_edit);
$stmt_select->execute();
$result = $stmt_select->get_result();

if ($result->num_rows === 0) {
    // Data tidak ditemukan
    $stmt_select->close();
    $koneksi->close();
    header("Location:data.php?status=error_not_found");
    exit();
}
$data_puding = $result->fetch_assoc();
$stmt_select->close();


// --- BAGIAN 2: Memproses Formulir (UPDATE) ---
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    
    // Ambil dan bersihkan data input dari formulir
    $nama      = trim($_POST['nama']);
    $rasa      = trim($_POST['rasa']);
    $harga     = (int)$_POST['harga'];
    $stok      = (int)$_POST['stok'];
    $deskripsi = trim($_POST['deskripsi']);
    $gambar_lama = $_POST['gambar_lama']; // Nama file gambar yang lama
    $gambar    = $gambar_lama; // Default: gunakan gambar lama

    // Validasi dasar
    if (empty($nama) || empty($rasa) || empty($deskripsi) || $harga <= 0) {
        $pesan_error = "Semua kolom wajib diisi, dan Harga/Stok harus lebih dari nol.";
    } else {
        
        // --- PROSES UPLOAD GAMBAR BARU (Jika ada) ---
        if (isset($_FILES['gambar_baru']) && $_FILES['gambar_baru']['error'] == 0) {
            
            $target_dir = __DIR__ . "/assets/img/";
            $file_name = basename($_FILES["gambar_baru"]["name"]);
            $file_extension = strtolower(pathinfo($file_name, PATHINFO_EXTENSION));
            $new_file_name = uniqid('puding_') . "." . $file_extension; 
            $target_file = $target_dir . $new_file_name;
            $upload_ok = 1;
            
            // Cek tipe file (hanya izinkan gambar)
            if($file_extension != "jpg" && $file_extension != "png" && $file_extension != "jpeg") {
                $pesan_error = "Maaf, hanya file JPG, JPEG, & PNG yang diizinkan.";
                $upload_ok = 0;
            }

            // Jika semua cek berhasil, pindahkan file
            if ($upload_ok == 1) {
                if (move_uploaded_file($_FILES["gambar_baru"]["tmp_name"], $target_file)) {
                    $gambar = $new_file_name; // Simpan nama file baru
                    
                    // Hapus gambar lama (jika bukan 'default.jpg' dan file ada)
                    if ($gambar_lama != 'default.jpg' && file_lama_exists($target_dir, $gambar_lama)) {
                        // Fungsi pembantu untuk cek file
                        unlink($target_dir . $gambar_lama);
                    }
                } else {
                    $pesan_error = "Maaf, terjadi kesalahan saat mengunggah file gambar baru.";
                }
            }
        }
        // Jika tidak ada gambar baru, $gambar tetap menggunakan $gambar_lama

        // --- PROSES UPDATE KE DATABASE ---
        if (empty($pesan_error)) {
            $stmt_update = $koneksi->prepare("UPDATE puding SET nama = ?, rasa = ?, harga = ?, stok = ?, deskripsi = ?, gambar = ? WHERE id = ?");
            // Perhatikan: $nama, $rasa, $deskripsi sudah di-escape oleh prepared statement
            $stmt_update->bind_param("ssiissi", $nama, $rasa, $harga, $stok, $deskripsi, $gambar, $id_edit);

            if ($stmt_update->execute()) {
                
                // UPDATE Berhasil! Redirect ke data.php
                $stmt_update->close();
                $koneksi->close();
                header("Location:data.php?status=success_update");
                exit();
                
            } else {
                $pesan_error = "Gagal mengupdate data: " . $stmt_update->error;
            }
            $stmt_update->close();
        }
        
        // Jika update gagal, kita harus me-load ulang data_puding untuk ditampilkan di form
        // Data yang dimasukkan pengguna (walaupun salah) tetap ditampilkan
        $data_puding = [
            'id' => $id_edit,
            'nama' => $nama,
            'rasa' => $rasa,
            'harga' => $harga,
            'stok' => $stok,
            'deskripsi' => $deskripsi,
            'gambar' => $gambar_lama // Gambar tetap yang lama jika upload gagal
        ];
    }
}

// Fungsi pembantu untuk cek file exists (tambahan kecil untuk keamanan)
function file_lama_exists($dir, $filename) {
    // Memastikan nama file tidak mengandung path traversal
    $clean_filename = basename($filename);
    return file_exists($dir . $clean_filename);
}

?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Puding | Pojok Puding</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    
    <!-- Custom Fonts (Inter for a modern look) -->
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@100..900&display=swap" rel="stylesheet">

    <style>
        /* ================================================= */
        /* === SKEMA WARNA KUSTOM (DISINKRONKAN DENGAN ADMIN LAIN) === */
        /* ================================================= */
        :root {
            --color-primary: #3b4d3b;      /* Hijau Tua */
            --color-accent: #FCB53B;      /* Kuning Cerah */
            --color-contrast: #A72703;     /* Cokelat Merah (untuk tombol Hapus) */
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
        
        /* Tombol Aksi (Tombol Update menggunakan Primary Color) */
        .btn-update-custom {
            background-color: var(--color-primary); 
            color: var(--color-light); 
            border-color: var(--color-primary);
            font-weight: 700;
            padding: 10px 20px;
            border-radius: 8px;
            transition: all 0.3s;
        }
        .btn-update-custom:hover {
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
            color: #6e866cff !important;
        }

        /* Card Form */
        .card-form {
            border-radius: 12px;
            box-shadow: 0 8px 25px rgba(0, 0, 0, 0.1); 
            border: none;
        }

        /* Preview Gambar */
        .img-preview { 
            width: 150px; 
            height: 150px; 
            object-fit: cover; 
            border-radius: 8px; 
            border: 2px solid var(--color-primary); /* Border sesuai Primary Color */
            padding: 3px;
            transition: transform 0.3s;
        }
        .img-preview:hover {
            transform: scale(1.03);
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

    <div class="container my-5">
        <br>
        <!-- JUDUL DAN TOMBOL KEMBALI (Layout disamakan dengan data.php) -->
        <div class="d-flex flex-column flex-md-row justify-content-between align-items-center mt-4 mb-5">
            <!-- Tombol Kembali -->
            <a href="data.php" class="btn btn-outline-custom mb-3 mb-md-0 order-md-1">
                <i class="bi bi-arrow-left-circle-fill me-1"></i> Kembali ke Data Menu
            </a>
            
            <!-- Judul Halaman (Dirapikan) -->
            <h2 class="text-center order-md-2">Edit Menu Puding: <?= htmlspecialchars($data_puding['nama']); ?></h2>
            
            <!-- Div kosong untuk menjaga keseimbangan layout desktop -->
            <div style="width: 200px;" class="order-md-3"></div>
        </div>
        
        <!-- Pesan Error/Sukses -->
        <?php if ($pesan_error): ?>
            <div class="alert alert-danger" role="alert">
                <i class="bi bi-exclamation-triangle-fill me-2"></i><?= $pesan_error; ?>
            </div>
        <?php endif; ?>

        <!-- FORMULIR INPUT - Data lama sudah terisi (value=...) -->
        <div class="card card-form p-4">
            <div class="card-body">
                <form method="POST" action="update.php?id=<?= $id_edit; ?>" enctype="multipart/form-data">
                    
                    <!-- Hidden field untuk menyimpan ID dan Gambar Lama -->
                    <input type="hidden" name="id" value="<?= $id_edit; ?>">
                    <input type="hidden" name="gambar_lama" value="<?= htmlspecialchars($data_puding['gambar']); ?>">
                    
                    <div class="row g-4">
                        <div class="col-md-6">
                            <label for="nama" class="form-label fw-bold">Nama Puding</label>
                            <input type="text" class="form-control form-control-lg" id="nama" name="nama" required value="<?= htmlspecialchars($data_puding['nama']); ?>">
                        </div>
                        <div class="col-md-6">
                            <label for="rasa" class="form-label fw-bold">Rasa Puding</label>
                            <input type="text" class="form-control form-control-lg" id="rasa" name="rasa" required value="<?= htmlspecialchars($data_puding['rasa']); ?>">
                        </div>
                        
                        <div class="col-md-4">
                            <label for="harga" class="form-label fw-bold">Harga (Rp)</label>
                            <input type="number" class="form-control form-control-lg" id="harga" name="harga" required min="1000" value="<?= htmlspecialchars($data_puding['harga']); ?>">
                        </div>
                        <div class="col-md-4">
                            <label for="stok" class="form-label fw-bold">Stok Awal (Jumlah)</label>
                            <input type="number" class="form-control form-control-lg" id="stok" name="stok" required min="0" value="<?= htmlspecialchars($data_puding['stok']); ?>">
                        </div>
                        <div class="col-md-4">
                            <label for="gambar_baru" class="form-label fw-bold">Ganti Gambar Puding</label>
                            <input type="file" class="form-control" id="gambar_baru" name="gambar_baru" accept="image/jpeg,image/png">
                            <small class="text-muted d-block mt-1">Biarkan kosong jika tidak ingin mengubah gambar. Maks: 2MB</small>
                            
                            <div class="mt-3">
                                <p class="mb-2 fw-semibold">Gambar Saat Ini:</p>
                                <img src="assets/img/<?= htmlspecialchars($data_puding['gambar']); ?>" 
                                        alt="Gambar Lama" 
                                        class="img-preview shadow-sm">
                            </div>
                        </div>

                        <div class="col-12">
                            <label for="deskripsi" class="form-label fw-bold">Deskripsi Puding</label>
                            <textarea class="form-control" id="deskripsi" name="deskripsi" rows="4" required><?= htmlspecialchars($data_puding['deskripsi']); ?></textarea>
                        </div>
                    </div>
                    
                    <button type="submit" class="btn btn-update-custom mt-5 w-100">
                        <i class="bi bi-arrow-up-circle-fill me-1"></i> UPDATE DATA PUDING
                    </button>
                </form>
            </div>
        </div>
    </div>
    
    <?php include 'includes/footer.php' ?>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>