// NIM      : 250102040
// NAMA     : Farah Aulia Rahman
// KELAS    : TI-2B

<?php
require_once "koneksi.php";

if ($_SERVER["REQUEST_METHOD"] != "POST") {
    header("Location: data.php");
    exit;
}

$id_no = $_POST['no_id'] ?? '';

if (!ctype_digit((string) $id_no)) {
    die("ID anggota tidak valid.");
}

$query = "DELETE FROM anggota WHERE id = ?";
$stmt = mysqli_prepare($koneksi, $query);

mysqli_stmt_bind_param($stmt, "i", $id_no);

if (mysqli_stmt_execute($stmt)) {
    mysqli_stmt_close($stmt);
    mysqli_close($koneksi);

    header("Location: data.php");
    exit;
} else {
    die("Gagal menghapus data: " . mysqli_stmt_error($stmt));
}
?>