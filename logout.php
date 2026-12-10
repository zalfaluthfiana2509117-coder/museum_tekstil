<?php
require "auth.php";

$_SESSION = [];
session_destroy();

header("Location: " . BASE_URL . "login.php?pesan=keluar");
exit;