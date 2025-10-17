<?php
session_start();
if (!isset($_SESSION['user_id'])) {
    header("Location: formlogin.php");
    exit;
}

$connect = mysqli_connect("localhost", "phpmyadmin", " ", "suaratersembunyi");
if (!$connect) {
    die("Koneksi gagal: " . mysqli_connect_error());
}

if (isset($_POST['post_id'])) {
    $post_id = intval($_POST['post_id']);
    $user_id = $_SESSION['user_id'];

    // Cek apakah user sudah like
    $check = mysqli_query($connect, "SELECT * FROM likes WHERE user_id='$user_id' AND post_id='$post_id'");
    if (mysqli_num_rows($check) > 0) {
        // Jika sudah like → hapus (unlike)
        mysqli_query($connect, "DELETE FROM likes WHERE user_id='$user_id' AND post_id='$post_id'");
    } else {
        // Kalau belum → tambahkan like
        mysqli_query($connect, "INSERT INTO likes (user_id, post_id) VALUES ('$user_id', '$post_id')");
    }
}

header("Location: homePage.php");
exit;
?>
