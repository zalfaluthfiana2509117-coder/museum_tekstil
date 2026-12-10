<?php
require "auth.php";
require BASE_PATH . "service/database.php";

// Jumlah koleksi yang terdokumentasi
$hasil_total = mysqli_query($conn, "SELECT COUNT(*) AS jml FROM koleksi_tekstil");
$total = mysqli_fetch_assoc($hasil_total)['jml'];

// 4 koleksi unggulan: yang punya foto didahulukan, lalu yang terbaru
$unggulan = mysqli_query($conn,
    "SELECT k.id_koleksi, k.judul_koleksi, k.tahun_perolehan, k.gambar, g.nama_kategori
     FROM koleksi_tekstil k
     JOIN kategori g ON k.id_kategori_fk = g.id_kategori
     ORDER BY (k.gambar IS NULL OR k.gambar = '') ASC, k.id_koleksi DESC
     LIMIT 4");

$judul_halaman = "Beranda - Museum Tekstil Jakarta";
include BASE_PATH . "layout/header.php";
?>

<section class="hero">
    <h1>Menyelami Kekayaan Wastra Nusantara</h1>
    <p>Jelajahi koleksi kain tradisional Nusantara di Museum Tekstil Indonesia.</p>
    <a href="<?= BASE_URL ?>katalog.php" class="btn">Jelajahi Katalog</a>
</section>

<div class="layout">
<main>
    <div class="banner">
    <h1>Selamat Datang di Museum Tekstil Indonesia</h1>
    <p>Museum Tekstil Indonesia merupakan museum khusus yang berfokus pada pelestarian tekstil tradisional dan kontemporer Indonesia, seperti batik, tenun, dan busana kontemporer. Melalui situs ini, kami menghadirkan koleksi museum secara digital agar dapat diakses oleh masyarakat luas, peneliti, maupun desainer.</p>
</div>


    <h2>Koleksi Unggulan</h2>

    <?php if (mysqli_num_rows($unggulan) == 0) { ?>
        <p class="status status-normal">Belum ada koleksi yang ditampilkan.</p>
    <?php } ?>

    <div class="card-grid">
    <?php while ($k = mysqli_fetch_assoc($unggulan)) { ?>
        <div class="card">
            <?php if ($k['gambar']) { ?>
                <img src="<?= BASE_URL ?>gambar/<?= htmlspecialchars($k['gambar']) ?>"
                     alt="<?= htmlspecialchars($k['judul_koleksi']) ?>">
            <?php } ?>
            <h4><?= htmlspecialchars($k['judul_koleksi']) ?></h4>
            <p><?= htmlspecialchars($k['nama_kategori']) ?> &middot; <?= $k['tahun_perolehan'] ?></p>
            <a href="<?= BASE_URL ?>detail.php?id=<?= $k['id_koleksi'] ?>" class="btn">Lihat Detail</a>
        </div>
    <?php } ?>
    </div>
</main>
</div>

<?php include BASE_PATH . "layout/footer.php"; ?>