<?php
require "auth.php";
require BASE_PATH . "service/database.php";

if (sudah_login()) {
    header("Location: " . BASE_URL . "index.php");
    exit;
}

$opsi_tujuan = [
    "belajar"    => "Belajar dan Edukasi",
    "penelitian" => "Penelitian",
    "desain"     => "Referensi Desain",
    "komunitas"  => "Hobi / Komunitas"
];
$opsi_sumber = [
    "medsos"    => "Media Sosial",
    "teman"     => "Teman / Keluarga",
    "website"   => "Website / Internet",
    "kampus"    => "Institusi Pendidikan",
    "kunjungan" => "Kunjungan Sebelumnya"
];

$galat = "";
$nama = $email = $no_hp = $tgl_lahir = $username = $sumber = "";
$id_jenis = 0;
$tujuan_pilih = [];

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $nama       = trim($_POST['nama_anggota'] ?? "");
    $email      = trim($_POST['email'] ?? "");
    $no_hp      = trim($_POST['no_hp'] ?? "");
    $tgl_lahir  = $_POST['tanggal_lahir'] ?? "";
    $username   = trim($_POST['username'] ?? "");
    $password   = $_POST['password'] ?? "";
    $konfirmasi = $_POST['konfirmasi'] ?? "";
    $id_jenis   = (int) ($_POST['id_jenis'] ?? 0);
    $sumber     = $_POST['sumber_info'] ?? "";

    $tujuan_pilih = $_POST['tujuan'] ?? [];
    if (!is_array($tujuan_pilih)) {
        $tujuan_pilih = [];
    }
    $tujuan_valid = array_values(array_intersect($tujuan_pilih, array_keys($opsi_tujuan)));

    $tgl_obj   = DateTime::createFromFormat('Y-m-d', $tgl_lahir);
    $tgl_valid = $tgl_obj && $tgl_obj->format('Y-m-d') == $tgl_lahir
                 && $tgl_lahir >= "1920-01-01" && $tgl_lahir <= date("Y-m-d");

    if ($nama == "" || $email == "" || $username == "" || $password == ""
        || $id_jenis == 0 || $tgl_lahir == "" || $sumber == "") {
        $galat = "Semua kolom bertanda * wajib diisi.";
    } elseif (!preg_match('/^[A-Za-z .\'\-]{3,100}$/', $nama)) {
        $galat = "Nama hanya boleh huruf (3-100 karakter), tanpa angka.";
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $galat = "Format email tidak valid.";
    } elseif ($no_hp != "" && !preg_match('/^\+?[0-9]{8,15}$/', $no_hp)) {
        $galat = "Nomor HP: angka 8-15 digit, boleh diawali +.";
    } elseif (!$tgl_valid) {
        $galat = "Tanggal lahir tidak valid.";
    } elseif (!preg_match('/^[A-Za-z0-9_]{4,20}$/', $username)) {
        $galat = "Username 4-20 karakter: huruf, angka, atau garis bawah.";
    } elseif (strlen($password) < 8) {
        $galat = "Password minimal 8 karakter.";
    } elseif ($password != $konfirmasi) {
        $galat = "Konfirmasi password tidak sama.";
    } elseif (count($tujuan_valid) == 0) {
        $galat = "Pilih minimal satu tujuan bergabung.";
    } elseif (!isset($opsi_sumber[$sumber])) {
        $galat = "Pilihan sumber informasi tidak valid.";
    } else {
        $cek = mysqli_prepare($conn, "SELECT id_anggota FROM anggota WHERE username = ? OR email = ?");
        mysqli_stmt_bind_param($cek, "ss", $username, $email);
        mysqli_stmt_execute($cek);
        mysqli_stmt_store_result($cek);

        if (mysqli_stmt_num_rows($cek) > 0) {
            $galat = "Username atau email sudah terdaftar.";
        } else {
            $hash         = password_hash($password, PASSWORD_DEFAULT);
            $no_hp_simpan = ($no_hp == "") ? null : $no_hp;
            $tujuan_simpan = implode(",", $tujuan_valid);

            $simpan = mysqli_prepare($conn,
                "INSERT INTO anggota (nama_anggota, email, no_hp, tanggal_lahir, username, password_hash, id_jenis_fk, tujuan, sumber_info)
                 VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)");
            mysqli_stmt_bind_param($simpan, "ssssssiss",
                $nama, $email, $no_hp_simpan, $tgl_lahir, $username, $hash, $id_jenis, $tujuan_simpan, $sumber);

            if (mysqli_stmt_execute($simpan)) {
                header("Location: " . BASE_URL . "login.php?pesan=daftar_berhasil");
                exit;
            } else {
                $galat = "Pendaftaran gagal, silakan coba lagi.";
            }
        }
    }
}

$jenis = mysqli_query($conn, "SELECT id_jenis, nama_jenis FROM jenis_keanggotaan ORDER BY id_jenis");

$judul_halaman = "Daftar Akun - Museum Tekstil Jakarta";
include BASE_PATH . "layout/header.php";
?>

<div class="layout">
<main>
    <section class="form-intro">
        <h1>Pendaftaran Akun</h1>
        <p>Bergabunglah di Museum Tekstil untuk menyelami kekayaan Wastra Nusantara.</p>
    </section>

    <form method="POST" class="registration-form" id="formDaftar">
        <p class="require-note"><span class="wajib">*</span> Wajib diisi</p>

        <?php if ($galat != "") { ?>
            <p class="status status-galat"><?= $galat ?></p>
        <?php } ?>

        <div class="form-group">
            <label for="nama_anggota">Nama Lengkap: <span class="wajib">*</span></label>
            <input type="text" id="nama_anggota" name="nama_anggota" placeholder="Masukkan nama lengkap"
                   value="<?= htmlspecialchars($nama) ?>" minlength="3" maxlength="100"
                   pattern="[A-Za-z .'\-]+" title="Hanya huruf, tanpa angka"
                   autocomplete="name" required>
        </div>

        <div class="form-group">
            <label for="email">Alamat Email: <span class="wajib">*</span></label>
            <input type="email" id="email" name="email" placeholder="nama@gmail.com"
                   value="<?= htmlspecialchars($email) ?>"
                   pattern="[a-zA-Z0-9._%+\-]+@[a-zA-Z0-9.\-]+\.[a-zA-Z]{2,}"
                   title="Format email: nama@domain.com" autocomplete="email" required>
            <small>Gunakan format email yang valid, contoh: nama@gmail.com</small>
        </div>

        <div class="form-group">
            <label for="no_hp">Nomor HP: <span class="opsional">(opsional)</span></label>
            <input type="tel" id="no_hp" name="no_hp" placeholder="081234567890 atau +6281234567890"
                   value="<?= htmlspecialchars($no_hp) ?>"
                   pattern="\+?[0-9]{8,15}"
                   title="Angka 8 sampai 15 digit, boleh diawali tanda + untuk format internasional"
                   autocomplete="tel">
            <small>Hanya angka, 8 sampai 15 digit. Boleh diawali + untuk format internasional.</small>
        </div>

        <div class="form-group">
            <label for="tanggal_lahir">Tanggal Lahir: <span class="wajib">*</span></label>
            <input type="date" id="tanggal_lahir" name="tanggal_lahir"
                   value="<?= htmlspecialchars($tgl_lahir) ?>"
                   min="1920-01-01" max="<?= date("Y-m-d") ?>" autocomplete="bday" required>
        </div>

        <div class="form-group">
            <label for="username">Username: <span class="wajib">*</span></label>
            <input type="text" id="username" name="username" placeholder="Contoh: siti_aminah"
                   value="<?= htmlspecialchars($username) ?>"
                   pattern="[A-Za-z0-9_]{4,20}" title="4-20 karakter: huruf, angka, atau garis bawah"
                   autocomplete="username" required>
        </div>

        <div class="form-group">
            <label for="password">Password: <span class="wajib">*</span></label>
            <input type="password" id="password" name="password" placeholder="Minimal 8 karakter"
                   minlength="8" autocomplete="new-password" required>
        </div>

        <div class="form-group">
            <label for="konfirmasi">Konfirmasi Password: <span class="wajib">*</span></label>
            <input type="password" id="konfirmasi" name="konfirmasi" placeholder="Ketik ulang password"
                   minlength="8" autocomplete="new-password" required>
        </div>

        <fieldset class="form-group">
            <legend>Jenis Keanggotaan: <span class="wajib">*</span></legend>
            <div class="choice-list">
                <?php while ($j = mysqli_fetch_assoc($jenis)) { ?>
                    <label class="choice-item">
                        <input type="radio" name="id_jenis" value="<?= $j['id_jenis'] ?>"
                               <?= $id_jenis == $j['id_jenis'] ? "checked" : "" ?> required>
                        <span><?= htmlspecialchars($j['nama_jenis']) ?></span>
                    </label>
                <?php } ?>
            </div>
        </fieldset>

        <fieldset class="form-group">
            <legend>Tujuan Bergabung: <span class="wajib">*</span></legend>
            <p class="field-description">Pilih satu atau beberapa tujuan Anda.</p>
            <div class="choice-list">
                <?php foreach ($opsi_tujuan as $kode => $label) { ?>
                    <label class="choice-item">
                        <input type="checkbox" name="tujuan[]" value="<?= $kode ?>"
                               <?= in_array($kode, $tujuan_pilih) ? "checked" : "" ?>>
                        <span><?= $label ?></span>
                    </label>
                <?php } ?>
            </div>
        </fieldset>

        <div class="form-group">
            <label for="sumber_info">Dari mana Anda mengetahui Museum Tekstil? <span class="wajib">*</span></label>
            <select id="sumber_info" name="sumber_info" required>
                <option value="" disabled <?= $sumber == "" ? "selected" : "" ?>>--Pilih Sumber Informasi--</option>
                <?php foreach ($opsi_sumber as $kode => $label) { ?>
                    <option value="<?= $kode ?>" <?= $sumber == $kode ? "selected" : "" ?>><?= $label ?></option>
                <?php } ?>
            </select>
        </div>

        <div class="form-actions">
            <button type="submit" class="btn-daftar">Daftar Sebagai Anggota</button>
            <button type="reset" class="btn-reset">Reset Formulir</button>
        </div>
        <p class="form-disclaimer">Sudah punya akun? <a href="<?= BASE_URL ?>login.php">Masuk di sini</a></p>
    </form>

    <script>
        // Tujuan Bergabung wajib: minimal satu kotak dicentang
        const tujuan = document.querySelectorAll('input[name="tujuan[]"]');
        function cekTujuan() {
            const ada = Array.from(tujuan).some(function (c) { return c.checked; });
            tujuan.forEach(function (c) { c.required = !ada; });
        }
        tujuan.forEach(function (c) { c.addEventListener("change", cekTujuan); });
        cekTujuan();
    </script>
</main>
</div>

<?php include BASE_PATH . "layout/footer.php"; ?>