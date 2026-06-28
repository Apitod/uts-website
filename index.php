<?php
$page_title = 'Hotel Claro Makassar | Extraordinary Hospitality';
$hero_mode = true;
require_once 'inc/header.php';
?>

    <main>
        <!-- Hero Section -->
        <section class="hero">
            <video src="heroVId.mp4" autoplay muted loop class="hero-img"></video>
            <div class="hero-content">
                <p>Selamat Datang di Kemewahan</p>
                <h1>Extraordinary Experiences</h1>
                <a href="rooms.php" class="btn" style="border-color: white; color: white;">Jelajahi Kamar Kami</a>
            </div>
        </section>

        <!-- About Section -->
        <section class="about reveal">
            <div class="container">
                <div class="section-title">
                    <h2>Warisan Keramahtamahan</h2>
                    <p>Hotel Claro Makassar menghadirkan perpaduan sempurna antara kenyamanan modern dan sentuhan budaya lokal yang hangat di jantung kota Makassar.</p>
                </div>
                <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 4rem; align-items: center;">
                    <img src="Assets/pool.jpg" alt="Tentang Kami" style="height: 500px; object-fit: cover;">
                    <div>
                        <h3>Kenyamanan Tak Tertandingi</h3>
                        <p style="margin: 1.5rem 0; color: var(--text-muted);">Terinspirasi dari keindahan alam dan elegansi desain minimalis, setiap sudut Claro Makassar dirancang untuk memberikan ketenangan bagi setiap tamu yang berkunjung.</p>
                        <p style="margin-bottom: 2rem; color: var(--text-muted);">Kami berkomitmen untuk memberikan layanan yang melampaui ekspektasi Anda, mulai dari kuliner yang menggugah selera hingga fasilitas relaksasi kelas dunia.</p>
                        <a href="#" class="btn">Selengkapnya</a>
                    </div>
                </div>
            </div>
        </section>

        <!-- Room Preview Section -->
        <section class="rooms-preview reveal" style="background-color: #f0eee9;">
            <div class="container">
                <div class="section-title">
                    <h2>Kamar & Suite</h2>
                    <p>Temukan ruang yang tepat untuk istirahat Anda.</p>
                </div>
                <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(300px, 1fr)); gap: 2rem;">
                    <div>
                        <img src="Assets/deluxe.jpg" alt="Deluxe Room" style="border-radius: 20px;">
                        <h3 style="margin: 1.5rem 0 0.5rem;">Deluxe Room</h3>
                        <p style="color: var(--text-muted); font-size: 0.9rem; margin-bottom: 1rem;">Mulai dari IDR 1.200.000 / Malam</p>
                        <a href="booking.php" style="font-size: 0.8rem; text-transform: uppercase; letter-spacing: 0.1em; color: var(--accent-color);">Lihat Detail</a>
                    </div>
                    <div>
                        <img src="Assets/deluxejunior.jpg" alt="Deluxe Junior" style="border-radius: 20px;">
                        <h3 style="margin: 1.5rem 0 0.5rem;">Deluxe Junior</h3>
                        <p style="color: var(--text-muted); font-size: 0.9rem; margin-bottom: 1rem;">Mulai dari IDR 2.500.000 / Malam</p>
                        <a href="booking.php" style="font-size: 0.8rem; text-transform: uppercase; letter-spacing: 0.1em; color: var(--accent-color);">Lihat Detail</a>
                    </div>
                    <div>
                        <img src="Assets/deluxePool.jpg" alt="Deluxe Pool" style="border-radius: 20px;">
                        <h3 style="margin: 1.5rem 0 0.5rem;">Deluxe Pool</h3>
                        <p style="color: var(--text-muted); font-size: 0.9rem; margin-bottom: 1rem;">Mulai dari IDR 5.000.000 / Malam</p>
                        <a href="booking.php" style="font-size: 0.8rem; text-transform: uppercase; letter-spacing: 0.1em; color: var(--accent-color);">Lihat Detail</a>
                    </div>
                </div>
            </div>
        </section>
    </main>

<?php require_once 'inc/footer.php'; ?>
