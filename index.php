<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Pojok Puding</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=EB+Garamond:ital,wght@0,400..800;1,400..800&family=Fraunces:ital,opsz,wght@0,9..144,100..900;1,9..144,100..900&family=Red+Hat+Mono:ital,wght@0,300..700;1,300..700&family=SUSE+Mono:ital,wght@0,100..800;1,100..800&display=swap" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Englebert&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="style.css">
    <link rel="stylesheet" href="https://unpkg.com/aos@2.3.1/dist/aos.css">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body>
    <?php include 'includes/navbar.php' ?>
    <section id="beranda" class="hero-section">
        <div class="slideshow-wrapper">
            <div class="slideshow-background">
                <div class="slide" style="background-image: url('assets/puding_matcha.jpg');"></div>
                <div class="slide" style="background-image: url('assets/puding_jagung.jpg');"></div>
                <div class="slide" style="background-image: url('assets/puding_banyak.jpg');"></div>
                </div>
                <div class="overlay"></div>
            <div class="hero-content" >
                <h1 data-aos="fade-up" data-aos-duration="1000" data-aos-delay="300" style="color: white;">
                    Welcome to <br>
                    <span class="highlight" style="font-size:200%; font-family:'Englebert';"><b>Pojok Puding</b></span>
                </h1>
                <p class="tagline" data-aos="fade-up" data-aos-duration="1300" data-aos-delay="50" style="color: white; font-family: 'Fraunces';">Pudingnya manis, harimu pun ikut manis!</p>
            </div>
        </div>
    </section>

    <section id="featured-content" class="featured-section-puding py-5">
    <div class="container my-5">
        
        <h2 class="text-center mb-4 fw-bolder" style="font-size: 2.5rem; color: #A72703;">
            Mengapa Harus Pojok Puding?
        </h2>
        <p class="text-center mb-5 text-secondary mx-auto" style="max-width: 768px;">
            Kami tidak hanya menjual puding, kami menjual kebahagiaan. Inilah tiga pilar yang membedakan setiap sajian Pojok Puding dari yang lain.
        </p>

        <div class="row text-center py-5"> 
            <div class="col-md-4 mb-4" data-aos="fade-up" data-aos-delay="100">
                <div class="feature-card-puding">
                    <i class="bi bi-star-fill"></i> <h5 class="fw-bold mt-3" style="color: #84994F;">Kualitas Bahan Premium</h5>
                    <p class="text-muted small mt-3">
                        Dipilih dari perkebunan terbaik, bahan-bahan segar menjamin tekstur lembut dan rasa yang autentik di setiap gigitan.
                    </p>
                </div>
            </div>

            <div class="col-md-4 mb-4" data-aos="fade-up" data-aos-delay="200">
                <div class="feature-card-puding">
                    <i class="bi bi-patch-check-fill"></i>
                    <h5 class="fw-bold mt-3" style="color: #84994F;">Resep Rahasia Keluarga</h5>
                    <p class="text-muted small mt-3">
                        Diwariskan turun-temurun, resep kami melalui proses pembuatan yang cermat, menghasilkan puding dengan cita rasa yang tak tertandingi.
                    </p>
                </div>
            </div>

            <div class="col-md-4 mb-4" data-aos="fade-up" data-aos-delay="300">
                <div class="feature-card-puding">
                    <i class="bi bi-brightness-high-fill"></i>
                    <h5 class="fw-bold mt-3" style="color: #84994F;">Selalu Fresh Setiap Hari</h5>
                    <p class="text-muted small mt-3">
                        Setiap puding dibuat hanya setelah pemesanan dikonfirmasi, memastikan kesegaran maksimal saat tiba di rumah Anda.
                    </p>
                </div>
            </div>

        </div>
    </div>
</section>

    <section id="promo" class="py-10 bg-gray-50"> <div class="container mx-auto px-4 flex flex-col md:flex-row items-center gap-10">
        <div class="w-full md:w-5/12 space-y-6">
            
            <h2 class="text-4xl font-bold text-gray-800" style="font-family: 'Fraunces', serif;">
                Terbaru dari Kami <br>
                <span class="badge text-bg-warning align-middle text-sm ms-2">Promo</span>
            </h2>

            <p class="text-lg text-gray-600 leading-relaxed">
                Jangan lewatkan kesempatan mencoba varian puding <strong>Best Seller</strong> kami minggu ini! 
                Dibuat dengan bahan-bahan premium yang segar, tekstur lembut, dan rasa manis yang pas di lidah.
                <br><br>
                <em>*Diskon 20% khusus pembelian 1 Desember 2025 s/d 17 Januari 2026.</em>
            </p>

            <div class="pt-2">
                <a href="order.php" class="btn btn-success btn-lg rounded-pill px-5 shadow-sm hover:shadow-lg transition-transform transform hover:scale-105">
                    <i class="bi bi-cart-fill me-2"></i> Pesan Sekarang
                </a>
                </div>
        </div> 
        <div class="w-full md:w-7/12">
            <div class="ml-auto shadow-2xl rounded-xl overflow-hidden border-4 border-white" style="max-width: 100%;"> 
                <?php include 'includes/carousel.php'?>
            </div>
        </div>
    </div>
    </section>

    <section id="produk">
        <?php include 'includes/produk.php' ?>
    </section>

     <div class="qna">
        <?php include 'includes/accordion.php' ?>
    </div>

    <section id="tentang" class="content-section">
        <br><br>
    <div class="wrapper">
        <h2 class="section-title text-center text-4xl font-bold mb-10" 
            style="color: var(--color-primary);"
            data-aos="fade-up" data-aos-duration="900" data-aos-delay="300">
            Kisah Kami di Pojok Puding
        </h2>

        <div class="about-container" data-aos="fade-up" data-aos-duration="1200" data-aos-delay="400">
            <div class="about-image">
                <div class="image-placeholder"></div> 
            </div>
            
            <div class="about-info-content">
                <h3>Resep Warisan & Cinta Rasa Lokal</h3>
                
                <p class="description-text">
                    Setiap gigitan adalah kelembutan yang memanjakan lidah, membangkitkan kenangan manis dan hangat. Kami berkomitmen pada kualitas dan inovasi rasa, dari klasik hingga unik!
                </p>
                
                <div class="stats-grid">
                    <div>
                        <h4>Produk Unggulan</h4>
                        <p>Varian lokal seperti jagung, ubi ungu, dan varian unik seperti rasa bunga telang </p>
                    </div>
                    <div>
                        <h4>Lokasi Utama</h4>
                        <p>Malang, Pasuruan, dan Sekitarnya</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
    </section>

    <?php include 'includes/footer.php' ?>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
    <script>
        AOS.init();
    </script>
</body>
</html>
