<?php
include 'koneksi.php';

$data_puding = [];
$pesan_error = '';
$query = "SELECT id, nama, rasa, harga, stok, deskripsi, gambar FROM puding ORDER BY nama ASC";
$result = $koneksi->query($query);

if ($result) {
    if ($result->num_rows > 0) {
        // Ambil semua hasil dan simpan dalam array
        while ($row = $result->fetch_assoc()) {
            $data_puding[] = $row;
        }
    } else {
        $pesan_error = "Belum ada data puding yang tersedia.";
    }
    $result->free();
} else {
    $pesan_error = "Gagal mengambil data dari database: " . $koneksi->error;
}

$koneksi->close();

function format_rupiah($angka) {
    return 'Rp ' . number_format($angka, 0, ',', '.');
}

function get_stock_status($stok) {
    if ($stok > 10) {
        return ['class' => 'stock-available', 'text' => 'Tersedia', 'disabled' => ''];
    } elseif ($stok > 0 && $stok <= 10) {
        return ['class' => 'stock-limited', 'text' => 'Terbatas', 'disabled' => ''];
    } else {
        return ['class' => 'stock-out', 'text' => 'Habis', 'disabled' => 'disabled'];
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Katalog Puding Modern Pojok Puding</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-T3c6CoIi6uLrA9TneNEoa7RxnatzjcDSCmG1MXxSR1GAsXEV/Dwwykc2MPK8M2HN" crossorigin="anonymous">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    
    <style>
        /* [ ... KODE CSS LAMA ANDA DI SINI ... ] */
        /* Definisi Variabel Warna Root */
        :root {
            --color-primary: #3b4d3b;       /* Hijau Tua */
            --color-accent: #FCB53B;       /* Kuning Cerah */
            --color-secondary: #FFE797;    /* Kuning Pucat */
            --color-contrast: #A72703;      /* Cokelat Merah */
            --color-light: #f9fdf9;         /* Hampir Putih (Untuk Latar) */
            --color-text-dark: #2c3e50;     /* Darker grey for main text */
            --color-text-light: #7f8c8d;    /* Lighter grey for secondary text */
        }

        /* --- Global & Typography Modern --- */
        body {
            font-family: 'Poppins', sans-serif; /* Menggunakan Poppins atau font modern lainnya */
            background-color: var(--color-light);
            color: var(--color-text-dark);
        }

        .product-katalog-container {
            padding: 4rem 0; /* Padding lebih besar */
        }

        .katalog-heading {
            color: var(--color-primary);
            font-weight: 700;
            font-size: 2.5rem; /* Ukuran font lebih besar */
            margin-bottom: 0.5rem;
            line-height: 1.2;
        }

        .katalog-subheading {
            color: var(--color-text-light);
            font-size: 1.1rem;
            margin-bottom: 3rem; /* Spasi lebih lega */
        }

        /* --- Modern Table Styling --- */
        .modern-puding-table {
            width: 100%;
            border-collapse: separate;
            border-spacing: 0;
            border-radius: 12px;
            overflow: hidden;
            box-shadow: 0 15px 30px rgba(0, 0, 0, 0.1); /* Shadow lebih lembut */
        }
        
        .modern-puding-table thead {
            background-color: var(--color-primary);
            color: var(--color-light);
            font-weight: 600;
        }

        .modern-puding-table th, 
        .modern-puding-table td {
            padding: 1.2rem 1.5rem; /* Padding lebih besar untuk ruang lega */
            border-bottom: 1px solid #e0e7e9; /* Garis pemisah halus */
        }

        .modern-puding-table tbody tr {
            background-color: white;
            transition: background-color 0.2s ease-in-out, transform 0.2s ease-in-out;
        }

        .modern-puding-table tbody tr:hover {
            background-color: var(--color-secondary); /* Hover yang lebih lembut */
            transform: translateY(-3px); /* Efek angkat halus */
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.08); /* Shadow saat hover */
        }

        .modern-puding-table tbody tr:last-child td {
            border-bottom: none; /* Hilangkan border bawah pada baris terakhir */
        }

        /* --- Gambar Produk Modern --- */
        .product-modern-image {
            width: 160px; /* Semakin besar dan menonjol */
            height: 160px;
            object-fit: cover;
            border-radius: 10px;
            border: 2px solid var(--color-accent);
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.08);
        }

        /* --- Nama Produk & Deskripsi --- */
        .product-main-title {
            font-size: 1.25rem;
            font-weight: 600;
            color: var(--color-primary);
            margin-bottom: 0.25rem;
        }

        .product-description-text {
            color: var(--color-text-light);
            font-size: 0.9rem;
            line-height: 1.5;
        }

        /* --- Indikator Stok Modern --- */
        .stock-tag {
            display: inline-flex;
            align-items: center;
            padding: 0.5rem 1rem;
            border-radius: 25px;
            font-size: 0.85rem;
            font-weight: 500;
            text-transform: uppercase;
        }

        .stock-tag-dot {
            height: 8px;
            width: 8px;
            border-radius: 50%;
            margin-right: 8px;
            flex-shrink: 0;
        }

        .stock-available { 
            background-color: var(--color-primary); 
            color: var(--color-light); 
        }
        .stock-available .stock-tag-dot { background-color: var(--color-light); }

        .stock-limited { 
            background-color: var(--color-accent); 
            color: var(--color-contrast); 
        }
        .stock-limited .stock-tag-dot { background-color: var(--color-contrast); }

        .stock-out { 
            background-color: var(--color-contrast); 
            color: var(--color-light); 
        }
        .stock-out .stock-tag-dot { background-color: var(--color-light); }
        
        /* --- Tombol Beli Modern --- */
        .action-buy-btn {
            background-color: var(--color-accent);
            color: var(--color-contrast);
            font-weight: 600;
            border: none;
            padding: 0.75rem 1.5rem;
            border-radius: 30px; /* Lebih pill-shaped */
            transition: all 0.3s ease-in-out;
            text-transform: uppercase; /* Teks uppercase */
            letter-spacing: 0.5px;
        }

        .action-buy-btn:hover {
            background-color: var(--color-primary);
            color: var(--color-light);
            transform: scale(1.05); /* Sedikit membesar saat hover */
            box-shadow: 0 8px 15px rgba(0, 0, 0, 0.15);
        }

        .action-buy-btn:disabled {
            background-color: #ced4da;
            color: #6c757d;
            cursor: not-allowed;
            transform: none;
            box-shadow: none;
        }

        /* --- Responsive Adjustments --- */
        @media (max-width: 992px) {
            .katalog-heading {
                font-size: 2rem;
            }
            .katalog-subheading {
                font-size: 1rem;
            }
            .modern-puding-table th, 
            .modern-puding-table td {
                padding: 1rem 1rem;
            }
            .product-modern-image {
                width: 100px;
                height: 100px;
            }
            .product-main-title {
                font-size: 1.1rem;
            }
            .product-description-text {
                font-size: 0.85rem;
            }
            .stock-tag {
                padding: 0.4rem 0.8rem;
                font-size: 0.8rem;
            }
            .action-buy-btn {
                padding: 0.6rem 1.2rem;
                font-size: 0.9rem;
            }
        }

        @media (max-width: 768px) {
            .modern-puding-table thead {
                display: none; /* Sembunyikan header tabel di layar kecil */
            }
            .modern-puding-table, 
            .modern-puding-table tbody, 
            .modern-puding-table tr, 
            .modern-puding-table td {
                display: block; /* Buat setiap baris dan sel menjadi blok */
                width: 100%;
            }
            .modern-puding-table tr {
                margin-bottom: 1.5rem;
                border: 1px solid #e0e7e9;
                border-radius: 10px;
                box-shadow: 0 5px 15px rgba(0, 0, 0, 0.05);
            }
            .modern-puding-table td {
                text-align: right;
                padding-left: 50%; /* Ruang untuk pseudo-element */
                position: relative;
            }
            .modern-puding-table td::before {
                content: attr(data-label); /* Gunakan atribut data-label */
                position: absolute;
                left: 1rem;
                width: calc(50% - 1.5rem);
                padding-right: 1rem;
                white-space: nowrap;
                text-align: left;
                font-weight: 600;
                color: var(--color-primary);
            }
            .product-modern-image {
                margin-left: auto;
                margin-right: auto;
                display: block;
            }
            .modern-puding-table td:first-child, /* Sembunyikan No. di tampilan mobile */
            .modern-puding-table td:nth-child(2) { /* Sembunyikan Gambar di tampilan mobile */
                display: none;
            }
            .modern-puding-table td:nth-child(3) { /* Kolom Varian Puding */
                text-align: center;
                padding-left: 1.5rem;
            }
            .modern-puding-table td:nth-child(3)::before {
                display: none; /* Hilangkan label "Varian Puding" */
            }
            .product-main-title {
                margin-top: 1rem;
                text-align: center;
            }
            .product-description-text {
                text-align: center;
            }
            .action-buy-btn {
                width: auto;
                margin: 0 auto;
                display: block;
            }
        }
    </style>
</head>
<body>

<section id="puding-catalog-view" class="product-katalog-container">
    <div class="container px-4">
        
        <div class="text-center mb-5 pb-3">
            <h2 class="katalog-heading">Daftar Pilihan Puding Modern</h2>
            <p class="katalog-subheading">Kreasikan harimu dengan sentuhan manis dari Pojok Puding!</p>
        </div>
        
        <?php if (!empty($pesan_error)): ?>
            <div class="alert alert-warning text-center" role="alert">
                <?= htmlspecialchars($pesan_error); ?>
            </div>
        <?php endif; ?>

        <div class="table-responsive">
            <table class="table modern-puding-table align-middle">
                <thead>
                    <tr>
                        <th scope="col" class="text-center" style="width: 5%;">No.</th>
                        <th scope="col" class="text-center" style="width: 18%;">Gambar Puding</th>
                        <th scope="col" style="width: 32%;">Varian Puding</th>
                        <th scope="col" class="text-center" style="width: 15%;">Harga</th>
                        <th scope="col" class="text-center" style="width: 15%;">Ketersediaan</th>
                        <th scope="col" class="text-center" style="width: 15%;">Beli</th>
                    </tr>
                </thead>
                <tbody>
                
                <?php $no = 1; ?>
                <?php if (!empty($data_puding)): ?>
                    <?php foreach ($data_puding as $puding): ?>
                    <?php $status_stok = get_stock_status($puding['stok']); ?>

                    <tr>
                        <td class="text-center" data-label="No."><?= $no++; ?></td>
                        <td class="text-center" data-label="Tampilan">
                            <img src="assets/img/<?= htmlspecialchars($puding['gambar']); ?>?v=<?= time(); ?>" 
                                alt="Gambar <?= htmlspecialchars($puding['nama']); ?>" 
                                class="product-modern-image">
                        </td>
                        <td data-label="Varian Puding">
                            <div class="product-main-title"><?= htmlspecialchars($puding['nama']); ?></div>
                            <p class="product-description-text">Rasa: <?= htmlspecialchars($puding['rasa']); ?> - <?= htmlspecialchars($puding['deskripsi']); ?></p>
                        </td>
                        <td class="text-center" data-label="Harga">
                            <?= format_rupiah($puding['harga']); ?>
                        </td>
                        <td class="text-center" data-label="Ketersediaan">
                            <span class="stock-tag <?= $status_stok['class']; ?>">
                                <span class="stock-tag-dot"></span> <?= $status_stok['text']; ?> (<?= $puding['stok']; ?>)
                            </span>
                        </td>
                        <td class="text-center" data-label="Aksi">
                            <?php if ($status_stok['disabled'] == ''): ?>
                                <a href="order.php?id=<?= $puding['id']; ?>" class="btn action-buy-btn w-100">
                                    Beli Sekarang
                                </a>
                            <?php else: ?>
                                <button class="btn action-buy-btn w-100" disabled>Stok Habis</button>
                            <?php endif; ?>
                        </td>
                    </tr>

                    <?php endforeach; ?>
                <?php endif; ?>

                </tbody>
            </table>
        </div>
        
    </div>
</section>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js" integrity="sha384-C6RzsynM9kWDrMNeT87bh95OGNyZPhcTNXj1NW7RuBCsyN/o0jlpcV8Qyq46cDfL" crossorigin="anonymous"></script>
</body>
</html>