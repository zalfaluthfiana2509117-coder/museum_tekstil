<?php
session_start();

// Nama folder proyek di htdocs (huruf harus persis sama)
const BASE_URL = "/museum_tekstil/";

// Lokasi folder di komputer, dipakai untuk include dari subfolder
define('BASE_PATH', __DIR__ . '/');

function sudah_login() {
    return isset($_SESSION['id_anggota']);
}

function wajib_login() {
    if (!sudah_login()) {
        header("Location: " . BASE_URL . "login.php?pesan=belum_login");
        exit;
    }
}

function wajib_admin() {
    if (!sudah_login() || $_SESSION['role'] != 'admin') {
        header("Location: " . BASE_URL . "login.php?pesan=bukan_admin");
        exit;
    }
}