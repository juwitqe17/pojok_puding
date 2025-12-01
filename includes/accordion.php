<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>FAQ Pojok Puding</title>
    
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    
    <style>
        /* Variabel Warna Pojok Puding */
        :root {
            --color-primary: #3b4d3b;     /* Hijau Tua */
            --color-secondary: #FFE797;   /* Kuning Pucat */
            --color-text-dark: #212529;   /* Abu-abu Gelap (Bootstrap Default) */
            --color-border: #adb5bd;      /* Border Abu-abu */
        }

        /* Container Utama */
        .chat-container {
            max-width: 500px;
            margin: 0 auto;
        }

        /* Base Chat Bubble */
        .chat-wrapper {
            display: flex;
            margin-bottom: 1.5rem;
        }

        /* Avatar */
        .chat-avatar {
            width: 40px;
            height: 40px;
            border-radius: 50%;
            overflow: hidden;
            flex-shrink: 0;
        }

        /* Chat Content */
        .chat-content {
            display: flex;
            flex-direction: column;
            max-width: 80%;
        }

        /* Header (Nama & Waktu) */
        .chat-header {
            font-size: 0.8rem;
            opacity: 0.7;
            margin-bottom: 0.25rem;
        }

        /* Bubble Style */
        .chat-bubble {
            padding: 0.75rem 1rem;
            border-radius: 1.25rem;
            position: relative;
            word-wrap: break-word; /* Memastikan teks tidak keluar */
        }

        /* --- STYLING CHAT START (Pembeli - Kiri) --- */
        .chat-start {
            justify-content: flex-start;
        }
        .chat-start .chat-avatar {
            margin-right: 0.75rem;
        }
        .chat-start .chat-bubble {
            background-color: white; /* Putih */
            color: var(--color-primary); /* Teks Hijau Tua */
            border: 1px solid var(--color-primary);
            border-bottom-left-radius: 0.25rem; /* Sudut Lancip */
        }
        .chat-start .chat-content {
            align-items: flex-start;
        }

        /* --- STYLING CHAT END (Admin - Kanan) --- */
        .chat-end {
            justify-content: flex-end;
            flex-direction: row-reverse;
        }
        .chat-end .chat-avatar {
            margin-left: 0.75rem;
        }
        .chat-end .chat-content {
            align-items: flex-end;
        }
        .chat-end .chat-header {
            text-align: right;
        }
        .chat-end .chat-bubble {
            background-color: white; /* Putih */
            color: var(--color-text-dark); /* Teks Hitam Pekat */
            border: 1px solid var(--color-border);
            border-bottom-right-radius: 0.25rem; /* Sudut Lancip */
        }
        
        /* Footer (Delivered/Seen) */
        .chat-footer {
            font-size: 0.7rem;
            opacity: 0.5;
            margin-top: 0.25rem;
        }
        
    </style>
</head>
<body>
    <section class="py-5 bg-white">
        <div class="container px-4">
            
            <h2 class="text-center mb-4" style="font-family: 'Fraunces', serif; color: var(--color-primary); font-size: 2rem; font-weight: bold;">
                Pertanyaan Umum (FAQ)
            </h2>
            <br>
            <div class="chat-container">
                
                <div class="chat-wrapper chat-start">
                    
                    <div class="chat-avatar">
                        <img alt="Avatar Pembeli" src="assets/pembeli.jpg" class="img-fluid">
                    </div>

                    <div class="chat-content">
                        <div class="chat-header">
                            Pembeli
                            <span class="ms-1 opacity-50">12:45</span>
                        </div>
                        <div class="chat-bubble">Berapa lama puding bisa bertahan?</div>
                        <div class="chat-footer">Delivered</div>
                    </div>
                </div>
                <div class="chat-wrapper chat-end">
                    
                    <div class="chat-avatar">
                        <img alt="Avatar Admin" src="assets/penjual.png" class="img-fluid">
                    </div>
                    
                    <div class="chat-content">
                        <div class="chat-header">
                            Admin Pojok Puding
                            <span class="ms-1 opacity-50">12:46</span>
                        </div>
                        <div class="chat-bubble">Karena kami tidak menggunakan pengawet, puding terbaik dikonsumsi dalam waktu 3 hari jika disimpan di dalam kulkas (suhu 4°C). Hindari paparan sinar matahari langsung.</div>
                        <div class="chat-footer">Seen at 12:46</div>
                    </div>
                </div>
                <div class="chat-wrapper chat-start">
                    
                    <div class="chat-avatar">
                        <img alt="Avatar Pembeli" src="assets/pembeli.jpg" class="img-fluid">
                    </div>

                    <div class="chat-content">
                        <div class="chat-header">
                            Pembeli
                            <span class="ms-1 opacity-50">12:45</span>
                        </div>
                        <div class="chat-bubble">Apakah ada varian bebas gula (sugar-free)?</div>
                        <div class="chat-footer">Delivered</div>
                    </div>
                </div>
                <div class="chat-wrapper chat-end">
                    
                    <div class="chat-avatar">
                        <img alt="Avatar Admin" src="assets/penjual.png" class="img-fluid">
                    </div>
                    
                    <div class="chat-content">
                        <div class="chat-header">
                            Admin Pojok Puding
                            <span class="ms-1 opacity-50">12:46</span>
                        </div>
                        <div class="chat-bubble">Tentu ada! Beberapa varian klasik kami (seperti Coklat dan Matcha) tersedia dalam pilihan rendah gula atau menggunakan pemanis alami. Silakan tanyakan ketersediaan varian ini saat memesan.</div>
                        <div class="chat-footer">Seen at 12:46</div>
                    </div>
                </div>
                
                <div class="chat-wrapper chat-start">
                    
                    <div class="chat-avatar">
                        <img alt="Avatar Pembeli" src="assets/pembeli.jpg" class="img-fluid">
                    </div>

                    <div class="chat-content">
                        <div class="chat-header">
                            Pembeli
                            <span class="ms-1 opacity-50">12:45</span>
                        </div>
                        <div class="chat-bubble">Apakah ada batas minimal pemesanan?</div>
                        <div class="chat-footer">Delivered</div>
                    </div>
                </div>
                <div class="chat-wrapper chat-end">
                    
                    <div class="chat-avatar">
                        <img alt="Avatar Admin" src="assets/penjual.png" class="img-fluid">
                    </div>
                    
                    <div class="chat-content">
                        <div class="chat-header">
                            Admin Pojok Puding
                            <span class="ms-1 opacity-50">12:46</span>
                        </div>
                        <div class="chat-bubble">Tidak ada batas minimal! Anda bisa memesan satuan. Namun, untuk pemesanan di atas 20 cup (khusus acara), mohon hubungi kami H-3.</div>
                        <div class="chat-footer">Seen at 12:46</div>
                    </div>
                </div>
            </div>
        </div>
    </section>
    
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
    <script>
        AOS.init();
    </script>
</body>
</html>