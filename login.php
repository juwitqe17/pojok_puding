<?php
include 'koneksi.php';

$error = '';
if (isset($_SESSION['is_logged_in']) && $_SESSION['is_logged_in'] === true) {
    header('Location: data.php');
    exit;
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $username = $_POST['username'] ?? '';
    $password = $_POST['password'] ?? '';
    
    $valid_username = 'juwita';
    $valid_password = 'juwita123'; 
    
    if ($username === $valid_username && $password === $valid_password) {
        $_SESSION['is_logged_in'] = true;
        $_SESSION['username'] = $username;
        
        header('Location: data.php');
        exit;
    } else {
        $error = 'Username atau Kata Sandi salah.';
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login Admin - Pojok Puding</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <script src="https://cdn.tailwindcss.com"></script>
    <script> tailwind.config = { corePlugins: { preflight: false, } } </script>

    <style>
        /* Mengadopsi Custom Styles dari navbar.html */
        :root {
            --color-primary-bg: #3b4d3b; /* Hijau Tua Navbar */
            --color-accent: #FCB53B; /* Kuning Cerah */
            --color-contrast: #A72703; /* Cokelat Merah */
        }
        body {
            background-color: #f7f7f7;
            display: flex;
            justify-content: center;
            align-items: center;
            min-height: 100vh;
        }
        .login-card {
            max-width: 400px;
            width: 100%;
            padding: 30px;
            border-radius: 15px;
            box-shadow: 0 10px 25px rgba(0, 0, 0, 0.1);
        }
        .btn-login {
            background-color: var(--color-accent);
            color: var(--color-contrast);
            border: none;
            transition: all 0.3s;
            font-weight: bold;
        }
        .btn-login:hover {
            background-color: var(--color-contrast);
            color: white;
        }
        .login-header {
            color: var(--color-primary-bg);
            font-weight: 700;
        }
    </style>
</head>
<body>
    <div class="card login-card">
        <div class="card-body">
            <h3 class="login-header text-center mb-4">
                <i class="bi bi-lock-fill me-2"></i> Area Admin
            </h3>
            
            <?php if ($error): ?>
                <!-- Menampilkan pesan error di sini -->
                <div class="alert alert-danger text-center"><?= htmlspecialchars($error); ?></div>
            <?php endif; ?>

            <form method="POST" action="login.php">
                <div class="mb-3">
                    <label for="username" class="form-label">Username</label>
                    <input type="text" class="form-control" id="username" name="username" required>
                </div>
                <div class="mb-4">
                    <label for="password" class="form-label">Password</label>
                    <input type="password" class="form-control" id="password" name="password" required>
                </div>
                <button type="submit" class="btn btn-login w-100">Login</button>
            </form>
            
            <p class="text-center text-muted mt-3 small">
                <a href="index.php" class="text-decoration-none" style="color:  #A72703;">Kembali ke Beranda</a>
            </p>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>