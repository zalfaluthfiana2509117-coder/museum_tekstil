<?php
require __DIR__ . "/../auth.php";
wajib_admin();
require BASE_PATH . "service/database.php";

$tambahan = "";

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $id = (int) ($_POST['id'] ?? 0);
    $stmt = mysqli_prepare($conn, "DELETE FROM koleksi_tekstil WHERE id_koleksi = ?");
    mysqli_stmt_bind_param($stmt, "i", $id);
    mysqli_stmt_execute($stmt);
    $tambahan = "?pesan=hapus";
}

header("Location: " . BASE_URL . "katalog.php" . $tambahan);
exit;