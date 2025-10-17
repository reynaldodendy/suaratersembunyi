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

if (isset($_POST['post_id']) && isset($_POST['content'])) {
    $post_id = intval($_POST['post_id']);
    $user_id = $_SESSION['user_id'];
    $content = mysqli_real_escape_string($connect, $_POST['content']);

    if (!empty(trim($content))) {
        $sql = "INSERT INTO comments (post_id, user_id, comment_text) VALUES ('$post_id', '$user_id', '$content')";
        mysqli_query($connect, $sql);
    }
}

header("Location: homePage.php");
exit;
?>
