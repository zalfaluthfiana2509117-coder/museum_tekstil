<?php
require "auth.php";
require BASE_PATH . "service/database.php";

if (sudah_login()) {
    header("Location: " . BASE_URL . "index.php");
    exit;
}

$galat = "";
$info = "";
$username = "";

// Pesan dari halaman lain (lewat alamat ?pesan=...)
$pesan_url = $_GET['pesan'] ?? "";
if ($pesan_url == "daftar_berhasil") {
    $info = "Pendaftaran berhasil, silakan masuk.";
} elseif ($pesan_url == "belum_login") {
    $info = "Silakan masuk dulu untuk membuka halaman tersebut.";
} elseif ($pesan_url == "bukan_admin") {
    $info = "Halaman tersebut khusus admin.";
} elseif ($pesan_url == "keluar") {
    $info = "Kamu sudah keluar.";
}

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $username = trim($_POST['username']);
    $password = $_POST['password'];

    $stmt = mysqli_prepare($conn,
        "SELECT id_anggota, nama_anggota, username, password_hash, role
         FROM anggota WHERE username = ?");
    mysqli_stmt_bind_param($stmt, "s", $username);
    mysqli_stmt_execute($stmt);
    $data = mysqli_fetch_assoc(mysqli_stmt_get_result($stmt));

    if (!$data) {
        $galat = "Akun belum terdaftar. <a href='" . BASE_URL . "daftar.php'>Daftar di sini</a>";
    } elseif (!password_verify($password, $data['password_hash'])) {
        $galat = "Password salah.";
    } else {
        session_regenerate_id(true);
        $_SESSION['id_anggota'] = $data['id_anggota'];
        $_SESSION['nama']       = $data['nama_anggota'];
        $_SESSION['username']   = $data['username'];
        $_SESSION['role']       = $data['role'];

        if ($data['role'] == 'admin') {
            header("Location: " . BASE_URL . "index.php");
        } else {
            header("Location: " . BASE_URL . "index.php");
        }
        exit;
    }
}

$judul_halaman = "Masuk - Museum Tekstil Indonesia";
include BASE_PATH . "layout/header.php";
?>

<div class="layout">
    <main>
        <section class="form-intro">
            <h1>Masuk</h1>
            <p>Masuk untuk menjelajahi katalog koleksi Museum Tekstil Indonesia.</p>
        </section>

        <form method="POST" class="registration-form form-login">
            <?php if ($info != "") { ?>
                <p class="status status-diskon"><?= $info ?></p>
            <?php } ?>
            <?php if ($galat != "") { ?>
                <p class="status status-galat"><?= $galat ?></p>
            <?php } ?>

            <div class="form-group">
                <label for="username">Username</label>
                <input type="text" id="username" name="username" placeholder="Masukkan username"
                       value="<?= htmlspecialchars($username) ?>" required>
            </div>

            <div class="form-group">
                <label for="password">Password</label>
                <input type="password" id="password" name="password" placeholder="Masukkan password" required>
            </div>

            <div class="form-actions">
                <button type="submit" class="btn-daftar">Masuk</button>
            </div>

            <p class="form-disclaimer">Belum punya akun? <a href="<?= BASE_URL ?>daftar.php">Daftar di sini</a></p>
        </form>
    </main>
</div>

<?php include BASE_PATH . "layout/footer.php"; ?>