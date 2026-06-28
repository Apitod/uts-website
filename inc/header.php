<?php
// Header Include
// Variabel dari halaman pemanggil:
//   $page_title  → judul halaman (opsional, default: 'Hotel Claro Makassar')
//   $hero_mode   → true jika header transparan (homepage)
//   $extra_css   → CSS tambahan inline (opsional)
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $page_title ?? 'Hotel Claro Makassar' ?></title>
    <!-- Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600&family=Playfair+Display:ital,wght@0,400;0,700;1,400&display=swap" rel="stylesheet">
    <!-- Main Style -->
    <link rel="stylesheet" href="style.css">
    <?php if (!empty($extra_css)): ?>
    <style><?= $extra_css ?></style>
    <?php endif; ?>
</head>
<?php if ($hero_mode ?? false): ?>
<body>
<header>
<?php else: ?>
<body style="background-color: #f8f8f8;">
<header style="position: relative; background: var(--text-color);">
<?php endif; ?>
    <div class="container">
        <nav>
            <a href="index.php" class="logo"><img src="claro.png" alt="claro"></a>
            <ul class="nav-links">
                <li><a href="index.php" style="color: white;">Beranda</a></li>
                <li><a href="rooms.php" style="color: white;">Kamar</a></li>
                <li><a href="booking.php" style="color: white;">Reservasi</a></li>
            </ul>
        </nav>
    </div>
</header>
