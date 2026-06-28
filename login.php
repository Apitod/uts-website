<?php
// Login — Autentikasi User
require_once 'config.php';

// Redirect kalo udah login
if (isset($_SESSION['user_id'])) {
    header('Location: booking.php');
    exit;
}

$error = '';

// Handle form submit
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username'] ?? '');
    $password = $_POST['password'] ?? '';

    if ($username === '' || $password === '') {
        $error = 'Username dan password harus diisi!';
    } else {
        // Cek ke database
        $query = "SELECT * FROM users WHERE username = '$username' AND password = '$password'";
        $result = mysqli_query($conn, $query);
        $user = mysqli_fetch_assoc($result);

        if ($user) {
            // Login berhasil → set session
            $_SESSION['user_id']   = $user['id'];
            $_SESSION['username']  = $user['username'];
            header('Location: booking.php');
            exit;
        } else {
            $error = 'Username atau password salah!';
        }
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login | Hotel Claro Makassar</title>
    <!-- Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600&family=Playfair+Display:ital,wght@0,400;0,700;1,400&display=swap" rel="stylesheet">
    <!-- Main Style -->
    <link rel="stylesheet" href="style.css">
    <style>
        body {
            height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            background-image: url('Assets/reception.jpg');
            background-size: cover;
            background-position: center;
            position: relative;
        }

        body::before {
            content: '';
            position: absolute;
            top: 0; left: 0; width: 100%; height: 100%;
            background: rgba(0, 0, 0, 0.4);
            z-index: 1;
        }

        .login-card {
            position: relative;
            z-index: 2;
            background: var(--white);
            width: 100%;
            max-width: 450px;
            padding: 4rem;
            box-shadow: 0 30px 60px rgba(0,0,0,0.1);
            text-align: center;
        }

        .login-card h1 {
            font-size: 2.5rem;
            margin-bottom: 0.5rem;
        }

        .login-card p {
            color: var(--text-muted);
            margin-bottom: 2.5rem;
            font-size: 0.9rem;
        }

        .login-footer {
            margin-top: 2rem;
            font-size: 0.85rem;
        }

        .login-footer a {
            color: var(--accent-color);
            text-decoration: underline;
        }

        .back-link {
            position: absolute;
            top: 2rem;
            left: 2rem;
            z-index: 3;
            color: white;
            text-transform: uppercase;
            font-size: 0.75rem;
            letter-spacing: 0.15em;
        }
    </style>
</head>
<body>

    <a href="index.php" class="back-link">← Kembali ke Beranda</a>

    <div class="login-card">
        <h1>Welcome Back</h1>
        <p>Silakan masuk ke akun Anda untuk mengelola reservasi.</p>

        <!-- Error Message -->
        <?php if ($error): ?>
        <div style="padding: 0.8rem 1rem; margin-bottom: 1.5rem; background: #fdf2f2; color: #c81e1e; border-radius: 4px; font-size: 0.85rem;">
            <?= htmlspecialchars($error) ?>
        </div>
        <?php endif; ?>

        <!-- Login Form -->
        <form method="POST">
            <div class="form-group" style="text-align: left;">
                <label for="username">Username atau Email</label>
                <input type="text" id="username" name="username" placeholder="Masukkan username" required
                    value="<?= htmlspecialchars($_POST['username'] ?? '') ?>">
            </div>
            <div class="form-group" style="text-align: left;">
                <label for="password">Kata Sandi</label>
                <input type="password" id="password" name="password" placeholder="Masukkan kata sandi" required>
            </div>

            <button type="submit" class="btn btn-primary" style="width: 100%; margin-top: 1rem;">Masuk</button>
        </form>

        <div class="login-footer">
            <a href="#">Lupa Kata Sandi?</a>
            <div style="margin-top: 1rem; color: var(--text-muted);">
                Belum punya akun? <a href="#">Daftar Sekarang</a>
            </div>
        </div>
    </div>

</body>
</html>
