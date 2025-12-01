<?php
include 'koneksi.php';

if (!isset($_GET['id']) || empty($_GET['id'])) {
    header("Location: data.php?status=error_no_id");
    exit();
}

$id_delete = (int)$_GET['id'];
$pesan_error = '';

$stmt_select = $koneksi->prepare("SELECT gambar FROM puding WHERE id = ?");
$stmt_select->bind_param("i", $id_delete);
$stmt_select->execute();
$result = $stmt_select->get_result();

if ($result->num_rows === 0) {
    header("Location: data.php?status=error_not_found");
    exit();
}

$data_puding = $result->fetch_assoc();
$gambar_lama = $data_puding['gambar'];
$stmt_select->close();

$stmt_delete = $koneksi->prepare("DELETE FROM puding WHERE id = ?");
$stmt_delete->bind_param("i", $id_delete);

if ($stmt_delete->execute()) {
    
    $target_dir = __DIR__ . "/assets/img/";
    
    if ($gambar_lama != 'default.jpg' && file_exists($target_dir . $gambar_lama)) {
        if (unlink($target_dir . $gambar_lama)) {
        } else {
            $pesan_error = "Data terhapus, tetapi gagal menghapus file gambar lama: " . $gambar_lama;
        }
    }
    
    header("Location: data.php?status=success_delete");
    exit();

} else {
    $pesan_error = "Gagal menghapus data: " . $stmt_delete->error;
    header("Location: data.php?status=error_db_delete&msg=" . urlencode($pesan_error));
    exit();
}

$stmt_delete->close();
$koneksi->close();

if (!empty($pesan_error)) {
    echo "<h2>Terjadi Kesalahan!</h2>";
    echo "<p>" . htmlspecialchars($pesan_error) . "</p>";
    echo '<a href="data.php">Kembali ke Data Menu</a>';
}
?>