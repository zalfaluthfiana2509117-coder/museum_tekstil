<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title><?= $judul_halaman ?? "Museum Tekstil Jakarta" ?></title>
    <link rel="stylesheet" href="<?= BASE_URL ?>style.css">
</head>
<body>
    <header>
        <div class="logo">Museum Tekstil Indonesia</div>

        <?php if (sudah_login()) { ?>
            <form action="<?= BASE_URL ?>katalog.php" method="GET">
                <input type="text" name="cari" class="search-bar" placeholder="Cari koleksi...">
            </form>
        <?php } ?>
    </header>

    <nav>
        <a href="<?= BASE_URL ?>index.php">Beranda</a>

        <?php if (!sudah_login()) { ?>
            <a href="<?= BASE_URL ?>login.php">Masuk</a>
            <a href="<?= BASE_URL ?>daftar.php">Daftar</a>
        <?php } else { ?>
            <a href="<?= BASE_URL ?>katalog.php">Katalog</a>

            <?php if ($_SESSION['role'] == 'admin') { ?>
                <a href="<?= BASE_URL ?>admin/tambah_koleksi.php">Tambah Koleksi</a>
                <a href="<?= BASE_URL ?>admin/tiket.php">Pemesanan Tiket</a>
            <?php } ?>

            <a href="<?= BASE_URL ?>logout.php">Keluar (<?= htmlspecialchars($_SESSION['username']) ?>)</a>
        <?php } ?>
    </nav>