<?php
require "auth.php";
wajib_login();
require BASE_PATH . "service/database.php";

$cari  = trim($_GET['cari'] ?? "");
$kata  = "%" . $cari . "%";
$admin = ($_SESSION['role'] == 'admin');

$stmt = mysqli_prepare($conn,
    "SELECT k.id_koleksi, k.judul_koleksi, k.nomor_inventaris, k.tahun_perolehan, k.gambar, g.nama_kategori
     FROM koleksi_tekstil k
     JOIN kategori g ON k.id_kategori_fk = g.id_kategori
     WHERE k.judul_koleksi LIKE ? OR k.nomor_inventaris LIKE ? OR g.nama_kategori LIKE ?
     ORDER BY k.id_koleksi DESC");
mysqli_stmt_bind_param($stmt, "sss", $kata, $kata, $kata);
mysqli_stmt_execute($stmt);
$hasil  = mysqli_stmt_get_result($stmt);
$jumlah = mysqli_num_rows($hasil);

$daftar_pesan = [
    "tambah" => "Koleksi berhasil ditambahkan.",
    "edit"   => "Koleksi berhasil diubah.",
    "hapus"  => "Koleksi berhasil dihapus."
];
$info = $daftar_pesan[$_GET['pesan'] ?? ""] ?? "";

$judul_halaman = "Katalog Koleksi - Museum Tekstil";
include BASE_PATH . "layout/header.php";
?>

<div class="layout">
<main>
    <h1>Katalog Koleksi</h1>

    <?php if ($info != "") { ?>
        <p class="status status-berhasil"><?= $info ?></p>
    <?php } ?>

    <?php if ($cari != "") { ?>
        <p>Hasil pencarian "<strong><?= htmlspecialchars($cari) ?></strong>": <?= $jumlah ?> koleksi.
           <a href="<?= BASE_URL ?>katalog.php">Tampilkan semua</a></p>
    <?php } else { ?>
        <p><?= $jumlah ?> koleksi</p>
    <?php } ?>

    <?php if ($admin) { ?>
        <a href="<?= BASE_URL ?>admin/tambah_koleksi.php" class="btn">+ Tambah Koleksi</a>
    <?php } ?>

    <?php if ($jumlah == 0) { ?>
        <p class="status status-normal">Tidak ada koleksi yang cocok.</p>
    <?php } ?>

    <div class="card-grid">
    <?php while ($k = mysqli_fetch_assoc($hasil)) { ?>
        <div class="card">
            <?php if ($k['gambar']) { ?>
                <img src="<?= BASE_URL ?>gambar/<?= htmlspecialchars($k['gambar']) ?>"
                     alt="<?= htmlspecialchars($k['judul_koleksi']) ?>">
            <?php } ?>
            <h4><?= htmlspecialchars($k['judul_koleksi']) ?></h4>
            <p><?= htmlspecialchars($k['nama_kategori']) ?> &middot; <?= $k['tahun_perolehan'] ?></p>

            <div class="card-aksi">
                <a href="<?= BASE_URL ?>detail.php?id=<?= $k['id_koleksi'] ?>" class="btn">Detail</a>

                <?php if ($admin) { ?>
                    <a href="<?= BASE_URL ?>admin/edit_koleksi.php?id=<?= $k['id_koleksi'] ?>" class="btn btn-secondary">Edit</a>
                    <form method="POST" action="<?= BASE_URL ?>admin/hapus_koleksi.php"
                          onsubmit="return confirm('Hapus koleksi ini?');">
                        <input type="hidden" name="id" value="<?= $k['id_koleksi'] ?>">
                        <button type="submit" class="btn btn-hapus">Hapus</button>
                    </form>
                <?php } ?>
            </div>
        </div>
    <?php } ?>
    </div>
</main>
</div>

<?php include BASE_PATH . "layout/footer.php"; ?>