<?php
// Pastikan koneksi ke database disertakan
include 'koneksi.php';

// Cek apakah data POST sudah terkirim
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Ambil dan sanitasi data input
    $id_pesanan = isset($_POST['id_pesanan']) ? (int)$_POST['id_pesanan'] : 0;
    $new_status = isset($_POST['new_status']) ? htmlspecialchars(trim($_POST['new_status'])) : '';

    // Validasi data
    if ($id_pesanan > 0 && !empty($new_status)) {
        
        // Daftar status yang diizinkan (pastikan sesuai dengan status di detail_pesanan.php)
        $allowed_status = ['Baru', 'Diproses', 'Selesai', 'Batal'];

        if (in_array($new_status, $allowed_status)) {
            // Query untuk melakukan UPDATE status pesanan
            $sql = "UPDATE pesanan SET status_pesanan = ? WHERE id = ?";
            
            // Persiapan statement
            if ($stmt = $koneksi->prepare($sql)) {
                
                // Binding parameter
                $stmt->bind_param("si", $new_status, $id_pesanan);
                
                // Eksekusi statement
                if ($stmt->execute()) {
                    // Berhasil diupdate
                    $message = "Status pesanan #{$id_pesanan} berhasil diperbarui menjadi '{$new_status}'.";
                    $status_type = "success";
                } else {
                    // Gagal eksekusi
                    $message = "Error saat mengupdate status: " . $stmt->error;
                    $status_type = "danger";
                }
                
                // Tutup statement
                $stmt->close();
            } else {
                // Gagal persiapan
                $message = "Error saat menyiapkan query: " . $koneksi->error;
                $status_type = "danger";
            }
        } else {
            // Status tidak valid
            $message = "Status baru yang dipilih tidak valid.";
            $status_type = "warning";
        }
    } else {
        // Data input tidak lengkap
        $message = "ID Pesanan atau Status baru tidak ditemukan.";
        $status_type = "warning";
    }

    // Tutup koneksi database
    $koneksi->close();

    // Arahkan kembali ke halaman detail_pesanan dengan pesan status
    // Gunakan URL encoding untuk memastikan pesan aman saat dikirim melalui URL
    $redirect_url = "detail_pesanan.php?id={$id_pesanan}&status={$status_type}&message=" . urlencode($message);
    header("Location: " . $redirect_url);
    exit();

} else {
    // Jika diakses tanpa metode POST, arahkan ke halaman utama data pesanan
    header('Location: pembeli_data.php');
    exit();
}
?>