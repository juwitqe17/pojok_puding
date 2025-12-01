<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

$is_logged_in = isset($_SESSION['is_logged_in']) && $_SESSION['is_logged_in'] === true;
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pojok Puding</title> 

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" 
          rel="stylesheet" 
          xintegrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" 
          crossorigin="anonymous">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">

    <script src="https://cdn.tailwindcss.com"></script>
    <script> tailwind.config = { corePlugins: { preflight: false, } } </script>

    <style>
    .navbar-puding-kustom {
        background-color: #3b4d3b !important;
        padding-top: 15px !important; 
        padding-bottom: 15px !important;
    }
    .navbar-puding-kustom .navbar-brand {
        color: #FFE797 !important; /* Kuning Pucat */
    }
    
    /* Styling untuk Offcanvas (Menu Samping) */
    .offcanvas-puding-kustom {
        background-color: #4e654eff !important; /* Hijau Tua */
    }
    .offcanvas-puding-kustom .offcanvas-body .offcanvas-link {
        color: #FFE797 !important; /* Kuning Pucat */
    }
    .offcanvas-puding-kustom .offcanvas-body .offcanvas-link-active {
        color: #FCB53B !important; /* Kuning Cerah */
        font-weight: bold;
    }
    .offcanvas-puding-kustom .offcanvas-body .offcanvas-link:hover {
        color: #A72703 !important; /* Cokelat Merah */
    }
    
    .btn-custom-search {
        background-color: #FCB53B; /* Kuning Cerah */
        color: #A72703; /* Teks Cokelat Merah */
        border-color: #FCB53B;
    }
    .btn-custom-search:hover {
        background-color: #A72703; /* Cokelat Merah saat hover */
        color: #FFE797; /* Teks Kuning Pucat */
        border-color: #A72703;
    }
    
    .thead-custom {
        background-color: #84994F !important; /* Hijau Tua */
        color: #FFE797; /* Kuning Pucat */
    }

    /* CSS Khusus Logo */
    .logo-image {
        height: 50px; /* Sesuaikan tinggi logo agar pas di navbar */
        width: auto;
    }

    /* Margin navbar toggler */
    .navbar-toggler{
        margin-right: 3% !important;
    }

    /* CSS Kustom untuk membuat input search menjadi putih */
    .offcanvas-puding-kustom .form-control-search-custom {
        background-color: white;
        color: #333; /* Teks berwarna gelap */
        border-color: #ccc;
    }
    .offcanvas-puding-kustom .form-control-search-custom::placeholder {
        color: #888; /* Warna placeholder */
    }
    </style>
</head>
<body>
    <nav class="navbar navbar-puding-kustom fixed-top" data-bs-theme="dark" style=" box-shadow: 0 4px 12px rgba(0,0,0,0.25);">
        <div class="container-fluid d-flex align-items-center justify-content-between">
            
            <div class="d-flex align-items-center" style="margin-left: 5%;">
                <div class="logo me-3"> <a href="index.php">
                        <img src="assets/logo-pdg.png" alt="Logo MCC" class="logo-image">
                    </a>
                </div>
                <a class="navbar-brand m-0" href="/pojok_puding/index.php" style="font-family:'Englebert';">Pojok Puding</a>
            </div>
            
            <button class="navbar-toggler" type="button" data-bs-toggle="offcanvas" data-bs-target="#offcanvasNavbar" aria-controls="offcanvasNavbar" aria-label="Toggle navigation">
                <span class="navbar-toggler-icon"></span>
            </button>
            
            <div class="offcanvas offcanvas-end offcanvas-puding-kustom" tabindex="-1" id="offcanvasNavbar" aria-labelledby="offcanvasNavbarLabel">
                
                <div class="offcanvas-header">
                    <h5 class="offcanvas-title" id="offcanvasNavbarLabel" style="color: #FBF5DE; margin-left: 14"><a class="navbar-brand" href="/pojok_puding/index.php" style="font-family:'Englebert'; font-size:larger">Toko Pojok Puding</a></h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="offcanvas" aria-label="Close"></button>
                </div>
                
                <div class="offcanvas-body">
                    <!-- TAUTAN UTAMA WEBSITE -->
                    <ul class="navbar-nav justify-content-end flex-grow-1 pe-3">
                        <li class="nav-item">
                            <a class="nav-link offcanvas-link" href="/pojok_puding/index.php">Beranda</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link offcanvas-link" href="/pojok_puding/index.php#promo">Promo</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link offcanvas-link" href="/pojok_puding/index.php#produk">Produk</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link offcanvas-link" href="/pojok_puding/index.php#tentang">Tentang Kami</a>
                        </li>
                    </ul>
                    
                    <!-- FORM PENCARIAN -->
                    <form class="d-flex mt-3" id="searchForm">
                        <input class="form-control me-2 form-control-search-custom" type="search" id="searchInput" placeholder="Cari Puding..." aria-label="Search"/>
                        <button class="btn btn-custom-search" type="submit">Cari</button>
                    </form>
                    <!-- AKHIR FORM PENCARIAN -->
                    
                    <hr style="border-color: #FFE797;" class="my-3">

                    <ul class="navbar-nav justify-content-end flex-grow-1 pe-3">
                    <?php if ($is_logged_in): ?>
                        <li class="nav-item">
                            <a class="nav-link offcanvas-link" href="/pojok_puding/data.php"><b><i class="bi bi-box-seam me-2"></i>Data Puding</b></a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link offcanvas-link" href="/pojok_puding/data_pemesan.php"><b><i class="bi bi-cart-check me-2"></i>Data Pemesan</b></a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link offcanvas-link text-danger" href="/pojok_puding/logout.php"><b><i class="bi bi-box-arrow-right me-2"></i>Logout</b></a>
                        </li>
                    <?php else: ?>
                        <li class="nav-item">
                            <a class="nav-link offcanvas-link text-success" href="/pojok_puding/login.php"><b><i class="bi bi-person-fill me-2"></i>Login</b></a>
                        </li>
                    <?php endif; ?>
                    </ul>
                        
                </div>
            </div>
        </div>
    </nav>

    
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js" 
            xintegrity="sha384-YvpcrYf0tY3lHB60NNkmXc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eN7N6jIeHz" 
            crossorigin="anonymous">
    </script>

    <!-- Script untuk menangani fungsi pencarian -->
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const searchForm = document.getElementById('searchForm');
            const searchInput = document.getElementById('searchInput');

            // Fungsi yang dipanggil saat form disubmit
            searchForm.addEventListener('submit', function(event) {
                // Mencegah form melakukan submit default (reload halaman)
                event.preventDefault(); 
                
                const query = searchInput.value.trim();
                
                if (query) {
                    window.location.href = `/pojok_puding/index.php?q=${encodeURIComponent(query)}#produk`;
                } else {
                    // Jika input kosong, kembalikan ke halaman index
                    window.location.href = `/pojok_puding/index.php#produk`;
                }
            });
        });
    </script>
</body>
</html>