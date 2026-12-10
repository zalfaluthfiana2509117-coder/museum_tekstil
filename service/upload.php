<?php
// Mengembalikan: nama file (berhasil), null (tidak ada file dipilih), false (gagal, pesan di $galat)
function simpan_gambar($file, &$galat) {
    if ($file['error'] == UPLOAD_ERR_NO_FILE) {
        return null;
    }
    if ($file['error'] != UPLOAD_ERR_OK) {
        $galat = "Upload foto gagal. Coba file lain.";
        return false;
    }
    if ($file['size'] > 2 * 1024 * 1024) {
        $galat = "Ukuran foto maksimal 2 MB.";
        return false;
    }

    $info  = @getimagesize($file['tmp_name']);
    $boleh = [IMAGETYPE_JPEG => "jpg", IMAGETYPE_PNG => "png", IMAGETYPE_WEBP => "webp"];
    if (!$info || !isset($boleh[$info[2]])) {
        $galat = "File harus berupa gambar JPG, PNG, atau WEBP.";
        return false;
    }

    $nama = "koleksi_" . bin2hex(random_bytes(6)) . "." . $boleh[$info[2]];
    if (!move_uploaded_file($file['tmp_name'], BASE_PATH . "gambar/" . $nama)) {
        $galat = "Gagal menyimpan file foto.";
        return false;
    }
    return $nama;
}