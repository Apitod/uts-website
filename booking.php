<?php
// Booking CRUD — Kelola Reservasi
require_once 'config.php';

// Cek login
if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit;
}

// HANDLE CRUD ACTIONS
$message = '';
$message_type = '';

// --- CREATE ---
if ($_SERVER['REQUEST_METHOD'] === 'POST' && ($_POST['action'] ?? '') === 'create') {
    $guest_name = trim($_POST['guest_name'] ?? '');
    $room_type  = $_POST['room_type'] ?? '';
    $check_in   = $_POST['check_in'] ?? '';
    $check_out  = $_POST['check_out'] ?? '';
    $notes      = trim($_POST['notes'] ?? '');

    if ($guest_name === '' || $room_type === '' || $check_in === '' || $check_out === '') {
        $message = 'Semua field wajib diisi!';
        $message_type = 'error';
    } elseif ($check_out <= $check_in) {
        $message = 'Tanggal check-out harus setelah check-in!';
        $message_type = 'error';
    } else {
        // Generate booking ID
        $query = "SELECT IFNULL(MAX(id), 0) as max_id FROM bookings";
        $result = mysqli_query($conn, $query);
        $row = mysqli_fetch_assoc($result);
        $last_id = $row['max_id'];

        $booking_id = 'BK-'.$last_id+1;

        $query = "INSERT INTO bookings (booking_id, guest_name, room_type, check_in, check_out, notes, status) VALUES ('$booking_id', '$guest_name', '$room_type', '$check_in', '$check_out', '$notes', 'Pending')";
        mysqli_query($conn, $query);

        $message = 'Reservasi berhasil ditambahkan! ID: ' . $booking_id;
        $message_type = 'success';
    }
}

// --- UPDATE ---
if ($_SERVER['REQUEST_METHOD'] === 'POST' && ($_POST['action'] ?? '') === 'update') {
    $edit_id    = $_POST['edit_id'] ?? '';
    $guest_name = trim($_POST['guest_name'] ?? '');
    $room_type  = $_POST['room_type'] ?? '';
    $check_in   = $_POST['check_in'] ?? '';
    $check_out  = $_POST['check_out'] ?? '';
    $notes      = trim($_POST['notes'] ?? '');
    $status     = $_POST['status'] ?? 'Pending';

    if ($guest_name === '' || $room_type === '' || $check_in === '' || $check_out === '') {
        $message = 'Semua field wajib diisi!';
        $message_type = 'error';
    } else {
        $query = "UPDATE bookings SET guest_name='$guest_name', room_type='$room_type', check_in='$check_in', check_out='$check_out', notes='$notes', status='$status' WHERE id=$edit_id";
        mysqli_query($conn, $query);

        $message = 'Reservasi berhasil diupdate!';
        $message_type = 'success';
    }
}

// --- DELETE ---
if (isset($_GET['action']) && $_GET['action'] === 'delete' && isset($_GET['id'])) {
    $id = $_GET['id'];
    $query = "DELETE FROM bookings WHERE id=$id";
    mysqli_query($conn, $query);

    $message = 'Reservasi berhasil dihapus!';
    $message_type = 'success';
}

// --- QUICK STATUS CHANGE ---
if (
    isset($_GET['action']) &&
    $_GET['action'] === 'status' &&
    isset($_GET['id']) &&
    isset($_GET['status'])
) {
    $allowed = ['Confirmed', 'Pending', 'Cancelled'];
    $new_status = $_GET['status'];

    if (in_array($new_status, $allowed)) {
        $id = $_GET['id'];
        $query = "UPDATE bookings SET status='$new_status' WHERE id=$id";
        mysqli_query($conn, $query);

        $message = 'Status berhasil diubah ke ' . htmlspecialchars($new_status) . '!';
        $message_type = 'success';
    }
}

// ================================================
// FETCH DATA
// ================================================
$query = "SELECT * FROM bookings ORDER BY id DESC";
$result = mysqli_query($conn, $query);
$bookings = mysqli_fetch_all($result, MYSQLI_ASSOC);

// Cek mode edit
$edit_mode = false;
$edit_data = null;

if (isset($_GET['edit'])) {
    $edit_id = $_GET['edit'];
    $query = "SELECT * FROM bookings WHERE id=$edit_id";
    $result = mysqli_query($conn, $query);
    $edit_data = mysqli_fetch_assoc($result);

    if ($edit_data) {
        $edit_mode = true;
    }
}

// ================================================
// RENDER PAGE
// ================================================
$page_title = 'Reservasi | Hotel Claro Makassar';
$hero_mode = false;
require_once 'inc/header.php';
?>


    <main class="container reveal" style="padding-top: 4rem; padding-bottom: 4rem;">
        <div class="section-title" style="text-align: left; margin-bottom: 3rem;">
            <h2>Kelola Reservasi</h2>
            <p>Halaman manajemen pemesanan kamar Hotel Claro Makassar.</p>
            <p style="margin-top: 0.5rem; font-size: 0.85rem;">
                Masuk sebagai: <strong><?= htmlspecialchars($_SESSION['username']) ?></strong>
                &nbsp;|&nbsp;
                <a href="logout.php" style="color: #c81e1e; text-decoration: underline;">Logout</a>
            </p>
        </div>

        <!-- Flash Message -->
        <?php if ($message): ?>
        <div style="padding: 1rem 1.5rem; margin-bottom: 2rem; border-radius: 4px; font-size: 0.9rem;
            background: <?= $message_type === 'success' ? '#e6f4ea' : '#fdf2f2' ?>;
            color: <?= $message_type === 'success' ? '#1e7e34' : '#c81e1e' ?>;">
            <?= htmlspecialchars($message) ?>
        </div>
        <?php endif; ?>

        <div style="display: grid; grid-template-columns: 2fr 1fr; gap: 3rem;">
            <!-- ============================================ -->
            <!-- TABEL DAFTAR PESANAN (READ)                  -->
            <!-- ============================================ -->
            <div class="booking-list">
                <h3 style="margin-bottom: 1.5rem;">Daftar Pesanan Terbaru</h3>
                <div class="table-container" style="margin-top: 0;">
                    <table>
                        <thead>
                            <tr>
                                <th>ID</th>
                                <th>Nama Tamu</th>
                                <th>Tipe Kamar</th>
                                <th>Check-in</th>
                                <th>Check-out</th>
                                <th>Status</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if (empty($bookings)): ?>
                            <tr>
                                <td colspan="7" style="text-align: center; color: var(--text-muted); padding: 2rem;">
                                    Belum ada reservasi.
                                </td>
                            </tr>
                            <?php else: ?>
                                <?php
                                // Warna badge status
                                $status_colors = [
                                    'Confirmed' => ['bg' => '#e6f4ea', 'color' => '#1e7e34'],
                                    'Pending'   => ['bg' => '#fff4e5', 'color' => '#b7791f'],
                                    'Cancelled' => ['bg' => '#fdf2f2', 'color' => '#c81e1e'],
                                ];
                                ?>
                                <?php foreach ($bookings as $b): ?>
                                <tr>
                                    <td>#<?= htmlspecialchars($b['booking_id']) ?></td>
                                    <td><?= htmlspecialchars($b['guest_name']) ?></td>
                                    <td><?= htmlspecialchars($b['room_type']) ?></td>
                                    <td><?= date('d M Y', strtotime($b['check_in'])) ?></td>
                                    <td><?= date('d M Y', strtotime($b['check_out'])) ?></td>
                                    <td>
                                        <?php $sc = $status_colors[$b['status']] ?? $status_colors['Pending']; ?>
                                        <span style="padding: 0.3rem 0.8rem; background: <?= $sc['bg'] ?>; color: <?= $sc['color'] ?>; font-size: 0.7rem; text-transform: uppercase; border-radius: 2px;">
                                            <?= htmlspecialchars($b['status']) ?>
                                        </span>
                                    </td>
                                    <td style="white-space: nowrap;">
                                        <a href="?edit=<?= $b['id'] ?>" style="color: var(--accent-color); font-size: 0.8rem; margin-right: 0.5rem;" title="Edit">✏️</a>
                                        <a href="?action=delete&id=<?= $b['id'] ?>" style="color: #c81e1e; font-size: 0.8rem;" title="Hapus" onclick="return confirm('Yakin hapus reservasi #<?= $b['booking_id'] ?>?')">🗑️</a>
                                    </td>
                                </tr>
                                <?php endforeach; ?>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>

            <!-- ============================================ -->
            <!-- FORM CREATE / EDIT                           -->
            <!-- ============================================ -->
            <div class="booking-form" style="background: white; padding: 2.5rem; border: 1px solid var(--border-color);">
                <h3 style="margin-bottom: 2rem;"><?= $edit_mode ? 'Edit Reservasi' : 'Buat Reservasi Baru' ?></h3>

                <form method="POST">
                    <?php if ($edit_mode): ?>
                        <input type="hidden" name="action" value="update">
                        <input type="hidden" name="edit_id" value="<?= $edit_data['id'] ?>">
                    <?php else: ?>
                        <input type="hidden" name="action" value="create">
                    <?php endif; ?>

                    <div class="form-group">
                        <label for="guest-name">Nama Lengkap</label>
                        <input type="text" id="guest-name" name="guest_name" placeholder="Contoh: Andi" required
                            value="<?= $edit_mode ? htmlspecialchars($edit_data['guest_name']) : '' ?>">
                    </div>

                    <div class="form-group">
                        <label for="room-type">Tipe Kamar</label>
                        <select id="room-type" name="room_type" required>
                            <option value="">Pilih Tipe Kamar</option>
                            <?php
                            $room_types = ['Deluxe Room', 'Executive Suite', 'Presidential Suite'];
                            foreach ($room_types as $rt):
                                $selected = ($edit_mode && $edit_data['room_type'] === $rt) ? 'selected' : '';
                            ?>
                                <option value="<?= $rt ?>" <?= $selected ?>><?= $rt ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>

                    <div class="form-group">
                        <label for="checkin">Tanggal Check-in</label>
                        <input type="date" id="checkin" name="check_in" required
                            value="<?= $edit_mode ? $edit_data['check_in'] : '' ?>">
                    </div>

                    <div class="form-group">
                        <label for="checkout">Tanggal Check-out</label>
                        <input type="date" id="checkout" name="check_out" required
                            value="<?= $edit_mode ? $edit_data['check_out'] : '' ?>">
                    </div>

                    <div class="form-group">
                        <label for="notes">Catatan Tambahan</label>
                        <textarea id="notes" name="notes" rows="4" placeholder="Permintaan khusus..."><?= $edit_mode ? htmlspecialchars($edit_data['notes']) : '' ?></textarea>
                    </div>

                    <?php if ($edit_mode): ?>
                        <div class="form-group">
                            <label for="status">Status</label>
                            <select id="status" name="status">
                                <option value="Pending" <?= $edit_data['status'] === 'Pending' ? 'selected' : '' ?>>Pending</option>
                                <option value="Confirmed" <?= $edit_data['status'] === 'Confirmed' ? 'selected' : '' ?>>Confirmed</option>
                                <option value="Cancelled" <?= $edit_data['status'] === 'Cancelled' ? 'selected' : '' ?>>Cancelled</option>
                            </select>
                        </div>
                    <?php endif; ?>

                    <button type="submit" class="btn btn-primary" style="width: 100%;">
                        <?= $edit_mode ? 'Update Reservasi' : 'Konfirmasi Pesanan' ?>
                    </button>

                    <?php if ($edit_mode): ?>
                        <a href="booking.php" class="btn" style="width: 100%; margin-top: 0.5rem; text-align: center; display: block;">Batal</a>
                    <?php endif; ?>
                </form>
            </div>
        </div>
    </main>

<?php require_once 'inc/footer.php'; ?>
