<?php
session_start();

$connect = mysqli_connect("localhost", "phpmyadmin", " ", "suaratersembunyi");

if (!$connect) {
    die("Koneksi gagal: " . mysqli_connect_error());
}

$username = $_POST['username'];
$password = $_POST['password'];

// simpan data user baru
$query = "INSERT INTO users (nama, password) VALUES ('$username', '$password')";
$result = mysqli_query($connect, $query);

if ($result) {
    // 🔹 ambil id user yang baru dibuat
    $new_id = mysqli_insert_id($connect);

    // 🔹 simpan ke session biar langsung login
    $_SESSION['user_id'] = $new_id;
    $_SESSION['username'] = $username;

    // 🔹 arahkan ke homepage
    echo '<script>
        alert("Akun berhasil dibuat! Selamat datang ' . $username . '");
        window.location="homePage.php";
    </script>';
} else {
    echo '<script>
        alert("Gagal membuat akun!");
        window.location="formdaftar.php";
    </script>';
}

mysqli_close($connect);
?>
