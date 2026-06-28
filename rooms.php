<?php
$page_title = 'Kamar & Suite | Hotel Claro Makassar';
$hero_mode = false;
require_once 'inc/header.php';
?>

    <main>
        <section class="rooms-hero" style="background: #1a1a1a; color: white; padding: 120px 0 60px; text-align: center;">
            <div class="container">
                <h1 style="font-size: 4rem; margin-bottom: 1rem;">Kamar & Suite</h1>
                <p style="letter-spacing: 0.3em; text-transform: uppercase; color: var(--accent-color);">Elegansi dalam setiap detail</p>
            </div>
        </section>

        <section class="rooms-list reveal">
            <div class="container">
                <!-- Room 1 -->
                <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 4rem; margin-bottom: 100px; align-items: center;">
                    <img src="Assets/deluxe.jpg" alt="Deluxe Room" style="height: 500px; object-fit: cover;">
                    <div>
                        <h2 style="font-size: 2.5rem; margin-bottom: 1.5rem;">Deluxe Room</h2>
                        <p style="color: var(--text-muted); margin-bottom: 2rem;">Nikmati kenyamanan maksimal di kamar Deluxe kami yang luas. Dilengkapi dengan fasilitas modern, tempat tidur ukuran king, dan pemandangan kota Makassar yang menawan.</p>
                        <ul style="margin-bottom: 2.5rem; color: var(--text-muted);">
                            <li style="margin-bottom: 0.5rem;">• 32 sqm / 344 sqf</li>
                            <li style="margin-bottom: 0.5rem;">• King Size or Twin Bed</li>
                            <li style="margin-bottom: 0.5rem;">• High-speed Wi-Fi</li>
                            <li style="margin-bottom: 0.5rem;">• 42-inch LED TV</li>
                        </ul>
                        <div style="display: flex; gap: 1rem; align-items: center;">
                            <span style="font-size: 1.5rem; font-family: var(--header-font);">IDR 1.200.000 <small style="font-size: 0.8rem; font-family: var(--body-font);">/ malam</small></span>
                            <a href="booking.php" class="btn btn-primary">Pesan Sekarang</a>
                        </div>
                    </div>
                </div>

                <!-- Room 2 -->
                <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 4rem; margin-bottom: 100px; align-items: center;">
                    <div style="order: 2;">
                        <img src="Assets/deluxejunior.jpg" alt="Deluxe Junior" style="height: 500px; object-fit: cover;">
                    </div>
                    <div style="order: 1;">
                        <h2 style="font-size: 2.5rem; margin-bottom: 1.5rem;">Executive Suite</h2>
                        <p style="color: var(--text-muted); margin-bottom: 2rem;">Dirancang untuk pelancong bisnis dan keluarga, Suite ini menawarkan ruang tamu terpisah, area kerja yang ergonomis, dan akses eksklusif ke Lounge kami.</p>
                        <ul style="margin-bottom: 2.5rem; color: var(--text-muted);">
                            <li style="margin-bottom: 0.5rem;">• 64 sqm / 688 sqf</li>
                            <li style="margin-bottom: 0.5rem;">• Living Area & Bedroom</li>
                            <li style="margin-bottom: 0.5rem;">• Bathtub & Rain Shower</li>
                            <li style="margin-bottom: 0.5rem;">• Espresso Machine</li>
                        </ul>
                        <div style="display: flex; gap: 1rem; align-items: center;">
                            <span style="font-size: 1.5rem; font-family: var(--header-font);">IDR 2.500.000 <small style="font-size: 0.8rem; font-family: var(--body-font);">/ malam</small></span>
                            <a href="booking.php" class="btn btn-primary">Pesan Sekarang</a>
                        </div>
                    </div>
                </div>

                <!-- Room 3 -->
                <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 4rem; align-items: center;">
                    <img src="Assets/deluxePool.jpg" alt="Deluxe Pool" style="height: 500px; object-fit: cover;">
                    <div>
                        <h2 style="font-size: 2.5rem; margin-bottom: 1.5rem;">Deluxe Pool</h2>
                        <p style="color: var(--text-muted); margin-bottom: 2rem;">Puncak kemewahan di Claro Makassar. Deluxe Pool kami menawarkan fasilitas terbaik, akses langsung ke kolam renang, dan pelayanan premium untuk kenyamanan absolut Anda.</p>
                        <ul style="margin-bottom: 2.5rem; color: var(--text-muted);">
                            <li style="margin-bottom: 0.5rem;">• 120 sqm / 1291 sqf</li>
                            <li style="margin-bottom: 0.5rem;">• Private Dining & Kitchen</li>
                            <li style="margin-bottom: 0.5rem;">• Luxury Amenities</li>
                            <li style="margin-bottom: 0.5rem;">• Panoramic City View</li>
                        </ul>
                        <div style="display: flex; gap: 1rem; align-items: center;">
                            <span style="font-size: 1.5rem; font-family: var(--header-font);">IDR 5.000.000 <small style="font-size: 0.8rem; font-family: var(--body-font);">/ malam</small></span>
                            <a href="booking.php" class="btn btn-primary">Pesan Sekarang</a>
                        </div>
                    </div>
                </div>
            </div>
        </section>
    </main>

<?php require_once 'inc/footer.php'; ?>
