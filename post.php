<?php
// ==================== PHP LOGIC ====================
session_set_cookie_params(0, "/");
session_start();

if (!isset($_SESSION['user_id'])) {
    header("Location: formlogin.php");
    exit;
}

$connect = mysqli_connect("localhost", "phpmyadmin", " ", "suaratersembunyi");
if (!$connect) {
    die("Koneksi gagal: " . mysqli_connect_error());
}

$user_id = $_SESSION['user_id'];
$username = $_SESSION['username'];

// Cek apakah user sudah punya profil (opsional, disesuaikan)
$cek = mysqli_query($connect, "SELECT * FROM profiles WHERE user_id = '$user_id'");
if (mysqli_num_rows($cek) > 0) {
    // Sudah punya profil → lanjut saja tanpa redirect
}

// Kalau form dikirim
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $title = $_POST['title'];
    $category = $_POST['category'];
    $content = $_POST['content'];
    $location = $_POST['location'];
    $tipe = $_POST['tipe'];

    $imageName = null;
    if (!empty($_FILES['image']['name'])) {
        $imageName = time() . '_' . basename($_FILES['image']['name']);
        $target = "uploads/" . $imageName;
        move_uploaded_file($_FILES['image']['tmp_name'], $target);
    }

    $query = mysqli_query($connect, "INSERT INTO posts (user_id, title, category, content, location, type, image) VALUES ('$user_id', '$title', '$category', '$content', '$location', '$tipe', '$imageName')");

    if ($query) {
        echo "p";
        echo "<script>
            alert('Postingan berhasil dikirim!');
            window.location='homePage.php';
        </script>";
        exit;
    } else {
        echo "<script>alert('Gagal menyimpan postingan!');</script>";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Lato:ital,wght@0,100;0,300;0,400;0,700;0,900;1,100;1,300;1,400;1,700;1,900&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="./styleHomePage.css" />
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Buat Postingan Baru - ACC Info</title>
    <script src="https://kit.fontawesome.com/6b6d2e7e58.js" crossorigin="anonymous"></script>
</head>
<body>
    <div class="container">
        <div class="containerPost">
            <div class="containerPost2">
                <h2 class="postTitleHeader">Buat Postingan Baru</h2>

                <!-- === FORM POST === -->
                <form method="POST" action="post.php" enctype="multipart/form-data" class="postForm">
                    <label for="title">Judul:</label>
                    <input type="text" id="title" name="title" placeholder="Masukkan judul..." class="input" required>

                    <label for="description">Deskripsi:</label>
                    <textarea id="description" name="content" placeholder="Tulis deskripsi postingan..." class="input bio" required></textarea>

                    <label for="category">Kategori:</label>
                    <select id="category" name="category" class="input" required>
                        <option value="">-- Pilih kategori --</option>
                        <option value="Edukasi">Pendidikan</option>
                        <option value="Ekonomi">Ekonomi</option>
                        <option value="Kesehatan">Kesehatan</option>
                        <option value="Lain-lain">Lain-lain</option>
                    </select>

                    <label for="tipe">Tipe Post:</label>
                    <select id="tipe" name="tipe" class="input" required>
                        <option value="">-- Pilih tipe --</option>
                        <option value="Cerita">Cerita</option>
                        <option value="Pertanyaan">Pertanyaan</option>
                    </select>

                    <label for="location">Lokasi (Provinsi):</label>
                    <select id="location" name="location" class="input" required>
                        <option value="">-- Pilih Provinsi --</option>
                        <option value="Aceh">Aceh</option>
                        <option value="Sumatera Utara">Sumatera Utara</option>
                        <option value="Sumatera Barat">Sumatera Barat</option>
                        <option value="Riau">Riau</option>
                        <option value="Jambi">Jambi</option>
                        <option value="Sumatera Selatan">Sumatera Selatan</option>
                        <option value="Bengkulu">Bengkulu</option>
                        <option value="Lampung">Lampung</option>
                        <option value="Kepulauan Bangka Belitung">Kepulauan Bangka Belitung</option>
                        <option value="Kepulauan Riau">Kepulauan Riau</option>
                        <option value="DKI Jakarta">DKI Jakarta</option>
                        <option value="Banten">Banten</option>
                        <option value="Jawa Barat">Jawa Barat</option>
                        <option value="Jawa Tengah">Jawa Tengah</option>
                        <option value="DI Yogyakarta">DI Yogyakarta</option>
                        <option value="Jawa Timur">Jawa Timur</option>
                        <option value="Bali">Bali</option>
                        <option value="Nusa Tenggara Barat">Nusa Tenggara Barat</option>
                        <option value="Nusa Tenggara Timur">Nusa Tenggara Timur</option>
                        <option value="Kalimantan Barat">Kalimantan Barat</option>
                        <option value="Kalimantan Tengah">Kalimantan Tengah</option>
                        <option value="Kalimantan Selatan">Kalimantan Selatan</option>
                        <option value="Kalimantan Timur">Kalimantan Timur</option>
                        <option value="Kalimantan Utara">Kalimantan Utara</option>
                        <option value="Sulawesi Utara">Sulawesi Utara</option>
                        <option value="Sulawesi Tengah">Sulawesi Tengah</option>
                        <option value="Sulawesi Selatan">Sulawesi Selatan</option>
                        <option value="Sulawesi Tenggara">Sulawesi Tenggara</option>
                        <option value="Gorontalo">Gorontalo</option>
                        <option value="Sulawesi Barat">Sulawesi Barat</option>
                        <option value="Maluku">Maluku</option>
                        <option value="Maluku Utara">Maluku Utara</option>
                        <option value="Papua">Papua</option>
                        <option value="Papua Barat">Papua Barat</option>
                        <option value="Papua Selatan">Papua Selatan</option>
                        <option value="Papua Tengah">Papua Tengah</option>
                        <option value="Papua Pegunungan">Papua Pegunungan</option>
                        <option value="Papua Barat Daya">Papua Barat Daya</option>
                    </select>

                    <label for="image">Upload Gambar (Opsional):</label>
                    <input type="file" id="image" name="image" class="input" accept="image/*">

                    <button type="submit" name="simpan" class="postButton">Post</button>
                </form>
            </div>
        </div>
    </div>

    <!-- === MOBILE NAV === -->
    <div class="mobileNav">
        <a href="./homePage.php"><i class="fa-solid fa-house"></i></a>
        <a href="./post.php"><i class="fa-solid fa-square-plus"></i></a>
        <a href="#"><i class="fa-solid fa-language"></i></a>
        <a href="./accPage.php"><i class="fa-solid fa-user"></i></a>
    </div>

    <div id="footer"></div>
    <script>
    fetch("footer.php")
        .then(res => res.text())
        .then(html => {
            document.getElementById("footer").outerHTML = html;
        });
    </script>
</body>
</html>
