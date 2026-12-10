<?php
require "../auth.php";
wajib_admin();

$judul_halaman = "Pemesanan Tiket - Museum Tekstil Jakarta";
include BASE_PATH . "layout/header.php";

// Aturan bisnis
$batas_rombongan = 20;
$persen_diskon = 15;

function rupiah($angka) {
    return "Rp " . number_format($angka, 0, ',', '.');
}

// Nilai awal formulir
$nama_pemesan = "";
$kategori = "umum";
$jumlah_tiket = "";
$hasil = false;
$galat = "";

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $nama_pemesan = trim($_POST['nama_pemesan']);
    $kategori = $_POST['kategori'];
    $jumlah_tiket = (int) $_POST['jumlah_tiket'];

    if ($nama_pemesan == "" || $jumlah_tiket < 1) {
        $galat = "Nama harus diisi dan jumlah tiket minimal 1.";
    } else {
        $hasil = true;

        if ($kategori == "pelajar") {
            $harga_satuan = 5000;
            $label_kategori = "Pelajar / Mahasiswa";
        } else {
            $harga_satuan = 10000;
            $label_kategori = "Umum";
        }

        $subtotal = $harga_satuan * $jumlah_tiket;

        if ($jumlah_tiket >= $batas_rombongan) {
            $diskon = $subtotal * $persen_diskon / 100;
            $pesan = "Rombongan memenuhi syarat, diskon " . $persen_diskon . "% diberikan.";
            $kelas = "status-diskon";
        } else {
            $diskon = 0;
            $pesan = "Belum memenuhi syarat diskon rombongan (minimal " . $batas_rombongan . " tiket).";
            $kelas = "status-normal";
        }

        $total_bayar = $subtotal - $diskon;
    }
}
?>

<div class="layout">
    <main>
        <h3>Pemesanan Tiket Kunjungan</h3>

        <form method="POST" class="form-tiket">
            <label for="nama_pemesan">Nama Pemesan</label>
            <input type="text" id="nama_pemesan" name="nama_pemesan"
                   value="<?= htmlspecialchars($nama_pemesan) ?>" placeholder="Contoh: Siti Aminah" required>

            <label for="kategori">Kategori Pengunjung</label>
            <select id="kategori" name="kategori" required>
                <option value="umum" <?= $kategori == "umum" ? "selected" : "" ?>>Umum</option>
                <option value="pelajar" <?= $kategori == "pelajar" ? "selected" : "" ?>>Pelajar / Mahasiswa</option>
            </select>

            <label for="jumlah_tiket">Jumlah Tiket</label>
            <input type="number" id="jumlah_tiket" name="jumlah_tiket"
                   value="<?= $jumlah_tiket ?>" min="1" max="500" placeholder="Contoh: 25" required>

            <button type="submit" class="btn">Hitung Biaya</button>
        </form>

        <?php if ($galat != "") { ?>
            <p class="status status-normal"><?= $galat ?></p>
        <?php } ?>

        <?php if ($hasil) { ?>
            <div class="hasil-tiket">
                <table class="metadata">
                    <tr><td>Nama Pemesan</td><td><?= htmlspecialchars($nama_pemesan) ?></td></tr>
                    <tr><td>Kategori</td><td><?= $label_kategori ?></td></tr>
                    <tr><td>Jumlah Tiket</td><td><?= $jumlah_tiket ?> tiket</td></tr>
                    <tr><td>Harga Satuan</td><td><?= rupiah($harga_satuan) ?></td></tr>
                    <tr><td>Subtotal</td><td><?= rupiah($subtotal) ?></td></tr>
                    <tr><td>Diskon</td><td><?= rupiah($diskon) ?></td></tr>
                    <tr><td>Total Bayar</td><td><strong><?= rupiah($total_bayar) ?></strong></td></tr>
                </table>
                <p class="status <?= $kelas ?>"><?= $pesan ?></p>
            </div>
        <?php } ?>
    </main>
</div>

<?php include BASE_PATH . "layout/footer.php"; ?>