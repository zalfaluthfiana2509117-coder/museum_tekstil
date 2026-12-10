<?php
require "auth.php";
wajib_login();
require BASE_PATH . "service/database.php";

$id = (int) ($_GET['id'] ?? 0);

$stmt = mysqli_prepare($conn,
    "SELECT k.nomor_inventaris, k.judul_koleksi, k.tahun_perolehan, k.deskripsi, k.gambar, g.nama_kategori
     FROM koleksi_tekstil k
     JOIN kategori g ON k.id_kategori_fk = g.id_kategori
     WHERE k.id_koleksi = ?");
mysqli_stmt_bind_param($stmt, "i", $id);
mysqli_stmt_execute($stmt);
$k = mysqli_fetch_assoc(mysqli_stmt_get_result($stmt));

if (!$k) {
    header("Location: " . BASE_URL . "katalog.php");
    exit;
}

$judul_halaman = $k['judul_koleksi'] . " - Museum Tekstil Jakarta";
include BASE_PATH . "layout/header.php";
?>

<div class="layout">
<main>
    <h1><?= htmlspecialchars($k['judul_koleksi']) ?></h1>

    <?php if ($k['gambar']) { ?>
        <img src="<?= BASE_URL ?>gambar/<?= htmlspecialchars($k['gambar']) ?>"
             alt="<?= htmlspecialchars($k['judul_koleksi']) ?>" class="detail-img">
    <?php } ?>

    <table class="metadata">
        <tr><td>Nomor Inventaris</td><td><?= htmlspecialchars($k['nomor_inventaris']) ?></td></tr>
        <tr><td>Kategori</td><td><?= htmlspecialchars($k['nama_kategori']) ?></td></tr>
        <tr><td>Tahun Perolehan</td><td><?= $k['tahun_perolehan'] ?></td></tr>
    </table>

    <?php if ($k['deskripsi']) { ?>
        <p><?= nl2br(htmlspecialchars($k['deskripsi'])) ?></p>
    <?php } ?>

    <a href="<?= BASE_URL ?>katalog.php" class="btn btn-secondary">&laquo; Kembali ke Katalog</a>
</main>
</div>

<?php include BASE_PATH . "layout/footer.php"; ?>