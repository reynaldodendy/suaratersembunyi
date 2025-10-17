<?php
session_start();

// Hapus semua data session
session_unset();
session_destroy();

// (Opsional) hapus cookie login kalau kamu pakai "remember me"
if (isset($_COOKIE[session_name()])) {
    setcookie(session_name(), '', time() - 3600, '/');
}

// Arahkan kembali ke halaman login
header("Location: formlogin.php");
exit;
?>