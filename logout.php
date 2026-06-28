<?php
// Logout — Hapus Session
session_start();
session_destroy();

header('Location: login.php');
exit;
?>
