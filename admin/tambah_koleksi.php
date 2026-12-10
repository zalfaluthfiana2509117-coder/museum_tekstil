<?php
require __DIR__ . "/../auth.php";
wajib_admin();
require BASE_PATH . "service/database.php";
require BASE_PATH . "service/upload.php";

$galat = "";
$nomor = $judul = $deskripsi = "";
$tahun = 0;
$id_kategori = 0;

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $nomor       = trim($_POST['nomor_inventaris']);
    $judul       = trim($_POST['judul_koleksi']);
    $tahun       = (int) $_POST['tahun_perolehan'];
    $id_kategori = (int) $_POST['id_kategori'];
    $deskripsi   = trim($_POST['deskripsi']);

    if ($nomor == "" || $judul == "" || $tahun == 0 || $id_kategori == 0) {
        $galat = "Nomor inventaris, judul, tahun, dan kategori wajib diisi.";
    } elseif ($tahun < 1000 || $tahun > (int) date("Y")) {
        $galat = "Tahun perolehan tidak valid.";
    } else {
        $cek = mysqli_prepare($conn, "SELECT id_koleksi FROM koleksi_tekstil WHERE nomor_inventaris = ?");
        mysqli_stmt_bind_param($cek, "s", $nomor);
        mysqli_stmt_execute($cek);
        mysqli_stmt_store_result($cek);

        if (mysqli_stmt_num_rows($cek) > 0) {
            $galat = "Nomor inventaris sudah dipakai koleksi lain.";
        } else {
            $gambar_simpan = simpan_gambar($_FILES['gambar'], $galat);

            if ($gambar_simpan !== false) {
                $simpan = mysqli_prepare($conn,
                    "INSERT INTO koleksi_tekstil (nomor_inventaris, judul_koleksi, tahun_perolehan, id_kategori_fk, deskripsi, gambar)
                     VALUES (?, ?, ?, ?, ?, ?)");
                mysqli_stmt_bind_param($simpan, "ssiiss", $nomor, $judul, $tahun, $id_kategori, $deskripsi, $gambar_simpan);

                if (mysqli_stmt_execute($simpan)) {
                    header("Location: " . BASE_URL . "katalog.php?pesan=tambah");
                    exit;
                } else {
                    $galat = "Gagal menyimpan data.";
                }
            }
        }
    }
}

$kategori = mysqli_query($conn, "SELECT id_kategori, nama_kategori FROM kategori ORDER BY nama_kategori");

$judul_halaman = "Tambah Koleksi - Museum Tekstil Jakarta";
include BASE_PATH . "layout/header.php";
?>

<div class="layout">
<main>
    <section class="form-intro">
        <h1>Tambah Koleksi</h1>
        <p>Isi data koleksi baru untuk ditampilkan di katalog.</p>
    </section>

    <form method="POST" enctype="multipart/form-data" class="registration-form">
        <?php if ($galat != "") { ?>
            <p class="status status-galat"><?= $galat ?></p>
        <?php } ?>

        <div class="form-group">
            <label for="nomor_inventaris">Nomor Inventaris <span class="wajib">*</span></label>
            <input type="text" id="nomor_inventaris" name="nomor_inventaris" placeholder="Contoh: MT-2011-009"
                   value="<?= htmlspecialchars($nomor) ?>" maxlength="30" required>
        </div>

        <div class="form-group">
            <label for="judul_koleksi">Judul Koleksi <span class="wajib">*</span></label>
            <input type="text" id="judul_koleksi" name="judul_koleksi" placeholder="Contoh: Batik Parang"
                   value="<?= htmlspecialchars($judul) ?>" maxlength="150" required>
        </div>

        <div class="form-group">
            <label for="tahun_perolehan">Tahun Perolehan <span class="wajib">*</span></label>
            <input type="number" id="tahun_perolehan" name="tahun_perolehan"
                   value="<?= $tahun ?: "" ?>" min="1000" max="<?= date("Y") ?>" required>
        </div>

        <div class="form-group">
            <label for="id_kategori">Kategori <span class="wajib">*</span></label>
            <select id="id_kategori" name="id_kategori" required>
                <option value="" disabled <?= $id_kategori == 0 ? "selected" : "" ?>>-- Pilih kategori --</option>
                <?php while ($g = mysqli_fetch_assoc($kategori)) { ?>
                    <option value="<?= $g['id_kategori'] ?>" <?= $id_kategori == $g['id_kategori'] ? "selected" : "" ?>>
                        <?= htmlspecialchars($g['nama_kategori']) ?>
                    </option>
                <?php } ?>
            </select>
        </div>

        <div class="form-group">
    <label for="gambar">Foto Koleksi <span class="opsional">(opsional)</span></label>
    <input type="file" id="gambar" name="gambar" accept="image/jpeg,image/png,image/webp,image/jpg">
    <small>Format JPG, PNG, atau WEBP. Maksimal 2 MB.</small>
</div>

        <div class="form-group">
            <label for="deskripsi">Deskripsi <span class="opsional">(opsional)</span></label>
            <textarea id="deskripsi" name="deskripsi" maxlength="1000"><?= htmlspecialchars($deskripsi) ?></textarea>
        </div>

        <div class="form-actions">
            <button type="submit" class="btn-daftar">Simpan Koleksi</button>
            <a href="<?= BASE_URL ?>katalog.php" class="btn btn-secondary">Batal</a>
        </div>
    </form>
</main>
</div>

<?php include BASE_PATH . "layout/footer.php"; ?>