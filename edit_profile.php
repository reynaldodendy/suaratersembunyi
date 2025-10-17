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

$user_id = $_SESSION['user_id'];

// Ambil data profil
$profile_result = mysqli_query($connect, "SELECT * FROM profiles WHERE user_id = '$user_id'");
$profile = mysqli_fetch_assoc($profile_result);

// Ambil username dari tabel users
$user_result = mysqli_query($connect, "SELECT nama FROM users WHERE id = '$user_id'");
$user_data = mysqli_fetch_assoc($user_result);
$current_username = $user_data['nama'] ?? '';

if (!$profile) {
    echo "<script>
        alert('Kamu belum punya profil, isi dulu ya!');
        window.location='add_profile.php';
    </script>";
    exit;
}

if (isset($_POST['update'])) {
    $full_name = $_POST['full_name'];
    $birth_date = $_POST['birth_date'];
    $bio = $_POST['bio'];
    $new_username = $_POST['username'];

    $check_user = mysqli_query($connect, "SELECT * FROM users WHERE nama='$new_username' AND id!='$user_id'");
    if (mysqli_num_rows($check_user) > 0) {
        echo "<script>alert('Username sudah digunakan orang lain!');</script>";
    } else {
        $photo_update = "";
        if (!empty($_FILES['photo']['name'])) {
            $photo_name = time() . '_' . basename($_FILES['photo']['name']);
            $target = "uploads/" . $photo_name;
            move_uploaded_file($_FILES['photo']['tmp_name'], $target);
            $photo_update = ", photo='$photo_name'";
        }

        $update_profile = mysqli_query($connect, "UPDATE profiles
            SET full_name='$full_name', birth_date='$birth_date', bio='$bio' $photo_update
            WHERE user_id='$user_id'");

        $update_username = mysqli_query($connect, "UPDATE users SET nama='$new_username' WHERE id='$user_id'");

        if ($update_profile && $update_username) {
            $_SESSION['username'] = $new_username; 
            echo "<script>
                alert('Profil berhasil diperbarui!');
                window.location='profileuser.php';
            </script>";
        } else {
            echo "<script>alert('Gagal memperbarui profil!');</script>";
        }
    }
}

$photo_path = "uploads/" . (!empty($profile['photo']) ? $profile['photo'] : "default.png");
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
    <title>Edit Profil - ACC Info</title>
</head>
<body>
    <nav id="navbar"></nav> 
    <script>
    fetch("navbar.php")
        .then(res => res.text())
        .then(html => {
        document.getElementById("navbar").outerHTML = html;
        });
    </script>

    <nav id="header"></nav>
    <script>
    fetch("header.php")
        .then(res => res.text())
        .then(html => {
        document.getElementById("header").outerHTML = html;
        });
    </script>

    <div class="containerProfile">
        <div class="containerProfile2">
            <img src="<?php echo htmlspecialchars($photo_path); ?>" class="accIcon accIconBig" id="profileImage" onclick="openModal()">
            <label for="photo" class="change-text">Ganti Profile Picture</label>
            <form method="POST" enctype="multipart/form-data" style="display: grid;" class="profileForm">
                <input type="file" name="photo" id="photo" accept="image/*" onchange="previewImage(event)" style="display:none;">
                
                <h1 class="profileUsername"><?php echo htmlspecialchars($current_username); ?></h1>
                <br>

                <label>Username Baru:</label>
                <input type="text" name="username" value="<?php echo htmlspecialchars($current_username); ?>" class="inputProfile" required>
                <br>
                
                <label>Nama Lengkap:</label>
                <input type="text" name="full_name" value="<?php echo htmlspecialchars($profile['full_name']); ?>" class="inputProfile" required>
                <br>
                
                <label>Tanggal Lahir:</label>
                <input type="date" name="birth_date" value="<?php echo htmlspecialchars($profile['birth_date']); ?>" class="inputProfile">
                <br>
                
                <label>Bio:</label>
                <textarea name="bio" placeholder="Bio..." class="inputProfile" rows="4"><?php echo htmlspecialchars($profile['bio']); ?></textarea>
                <br>

                <button type="submit" name="update" class="saveButton">Simpan Perubahan</button>
            </form>
            <br>
            <a href="profileuser.php" class="backLink">Kembali ke Profil</a>
        </div>
    </div>

    <div class="mobileNav">
        <a href="./homePage.php"><i class="fa-solid fa-house"></i></a>
        <a href="./post.php"><i class="fa-solid fa-square-plus"></i></a>
        <a href="#"><i class="fa-solid fa-language"></i></a>
        <a href="./accPage.php"><i class="fa-solid fa-user"></i></a>
    </div>

    <div id="bottomNav"></div>
    <script>
    fetch("bottomNav.php")
    .then(res => res.text())
    .then(html => {
        document.getElementById("bottomNav").outerHTML = html;
        const currentPage = window.location.pathname.split("/").pop().replace(".php", "");
        document.querySelectorAll(".mobileBottomNav .nav-item").forEach(item => {
            if (item.getAttribute("data-tab") === currentPage) {
                item.classList.add("active");
            }
        });
    });
    </script>

    <div id="imageModal" class="modal" onclick="closeModal()">
        <img id="modalImg" src="">
    </div>

    <script>
    function previewImage(event) {
        const img = document.getElementById('profileImage');
        img.src = URL.createObjectURL(event.target.files[0]);
    }

    document.querySelector('.change-text').addEventListener('click', () => {
        document.getElementById('photo').click();
    });

    function openModal() {
        const modal = document.getElementById('imageModal');
        const modalImg = document.getElementById('modalImg');
        const img = document.getElementById('profileImage');
        modal.style.display = 'flex';
        modalImg.src = img.src;
    }

    function closeModal() {
        document.getElementById('imageModal').style.display = 'none';
    }
    </script>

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
