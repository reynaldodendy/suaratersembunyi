<?php
// Ensure proper session configuration
session_set_cookie_params(0, "/", "", false, true);
session_start();

// Clear any existing session data to prevent conflicts
session_unset();

$connect = mysqli_connect("localhost","phpmyadmin"," ","suaratersembunyi");
if (!$connect) die("Koneksi gagal: " . mysqli_connect_error());

if (isset($_POST['username'])) {
    $user = mysqli_real_escape_string($connect, $_POST['username']);
    $pass = mysqli_real_escape_string($connect, $_POST['password']);

    $query = mysqli_query($connect, "SELECT * FROM users WHERE nama = '$user' AND password = '$pass'");
    if (mysqli_num_rows($query) > 0) {
        $data = mysqli_fetch_assoc($query);
        
        // Set session variables
        $_SESSION['username'] = $data['nama'];
        $_SESSION['user_id'] = $data['id'];
        
        // Debug - uncomment to verify session data is set correctly
        // echo "<pre>Session data: "; print_r($_SESSION); echo "</pre>"; exit;
        
        // Ensure session is written before redirect
        session_write_close();
        
        header("Location: homePage.php");
        exit;
    } else {
        echo '<script>alert("Login gagal, username atau password salah!"); window.location="formlogin.php";</script>';
        exit;
    }
}
?>
