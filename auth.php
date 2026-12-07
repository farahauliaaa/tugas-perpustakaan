// NIM      : 250102040
// NAMA     : Farah Aulia Rahman
// KELAS    : TI-2B

<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}
?>