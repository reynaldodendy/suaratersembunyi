<?php
// ==================== BAGIAN PHP ====================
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

// Cek apakah user sudah punya profil
$cek = mysqli_query($connect, "SELECT * FROM profiles WHERE user_id = '$user_id'");
if (mysqli_num_rows($cek) > 0) {
    echo "<script>
        alert('Kamu sudah punya profil, silakan edit saja.');
        window.location='edit_profile.php';
    </script>";
    exit;
}

// Kalau form dikirim
if (isset($_POST['simpan'])) {
    $full_name = $_POST['full_name'];
    $birth_date = $_POST['birth_date'];
    $bio = $_POST['bio'];

    // Upload foto jika ada
    $photo_name = null;
    if (!empty($_FILES['photo']['name'])) {
        $photo_name = time() . '_' . basename($_FILES['photo']['name']);
        $target = "uploads/" . $photo_name;
        move_uploaded_file($_FILES['photo']['tmp_name'], $target);
    }

    $query = mysqli_query($connect, "INSERT INTO profiles (user_id, full_name, birth_date, bio, photo)
                                    VALUES ('$user_id', '$full_name', '$birth_date', '$bio', '$photo_name')");

    if ($query) {
        echo "<script>
            alert('Profil berhasil dibuat!');
            window.location='profileuser.php';
        </script>";
    } else {
        echo "<script>alert('Gagal menyimpan profil!');</script>";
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
    <title>Buat Profil - ACC Info</title>
    <script src="https://kit.fontawesome.com/6b6d2e7e58.js" crossorigin="anonymous"></script>
</head>
<body>

    <!-- NAVBAR -->
    <nav id="navbar"></nav> 
    <script>
    fetch("navbar.php")
        .then(res => res.text())
        .then(html => {
            document.getElementById("navbar").outerHTML = html;
        });
    </script>

    <!-- HEADER -->
    <nav id="header"></nav>
    <script>
    fetch("header.php")
        .then(res => res.text())
        .then(html => {
            document.getElementById("header").outerHTML = html;
        });
    </script>

    <!-- ==================== PROFILE FORM ==================== -->
    <div class="containerProfile">
        <div class="containerProfile2">
            <img src="./asset/acc icon.png" class="accIcon accIconBig">
            <h1 class="profileUsername">
                Buat Profil Baru - <?php echo htmlspecialchars($username); ?>
            </h1>
            <br>

            <form method="POST" enctype="multipart/form-data" style="display: grid;" class="profileForm">
                <label for="full_name">Name:</label>
                <input type="text" id="full_name" name="full_name" placeholder="Nama panjang..." class="name inputProfile" required>
                <br>

                <label for="birth_date">Birthday:</label>
                <input type="date" id="birth_date" name="birth_date" class="date inputProfile">
                <br>

                <label for="bio">Bio:</label>
                <textarea id="bio" name="bio" placeholder="Bio..." class="bio inputProfile"></textarea>
                <br>

                <label for="photo">Foto Profil:</label>
                <input type="file" id="photo" name="photo" accept="image/*" class="inputProfile">
                <br>

                <button type="submit" name="simpan" class="saveButton">Save</button>
            </form>
        </div>
    </div>

    <!-- ==================== MOBILE NAV ==================== -->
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

    <!-- ==================== FOOTER & MODAL SCRIPT ==================== -->
    <div id="modalOverlay" class="modal-overlay" style="display: none;">
        <div class="modal-box">
            <button class="modal-close" onclick="closeModal()">×</button>
            <div id="modalContent">Loading...</div>
        </div>
    </div>

    <script>
        function openPostModal() {
            document.getElementById("modalOverlay").style.display = "flex";
            fetch("post.php")
                .then(res => res.text())
                .then(html => {
                    document.getElementById("modalContent").innerHTML = html;
                });
        }

        function closeModal() {
            document.getElementById("modalOverlay").style.display = "none";
        }

        document.getElementById("modalOverlay").addEventListener("click", function(e) {
            if (!e.target.closest(".modal-box")) {
                closeModal();
            }
        });
    </script>

    <script>
        function toggleAccountMenu(e) {
            const menu = document.getElementById("accountMenu");
            const rect = e.target.getBoundingClientRect();

            menu.style.display = menu.style.display === "block" ? "none" : "block";
            menu.style.position = "fixed";
            menu.style.top = rect.bottom + "px";
            menu.style.left = rect.left - 50 + "px";
        }

        document.addEventListener("click", function(e) {
            const menu = document.getElementById("accountMenu");
            if (!e.target.closest(".accIcon") && !e.target.closest(".account-menu")) {
                menu.style.display = "none";
            }
        });
    </script>

    <script>
        function openMobileAccountMenu(event) {
            event.preventDefault();
            event.stopPropagation();

            const menu = document.getElementById("mobileAccountMenu");
            const icon = event.currentTarget.querySelector("img");
            const rect = icon.getBoundingClientRect();

            menu.style.position = "fixed";
            menu.style.left = (rect.left - 100) + "px";
            menu.style.top = (rect.top - 100) + "px";
            menu.style.display = "block";

            document.addEventListener("click", function close(e) {
                if (!e.target.closest("#mobileAccountMenu") && !e.target.closest(".nav-item")) {
                    menu.style.display = "none";
                    document.removeEventListener("click", close);
                }
            });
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
